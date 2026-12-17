<?php
/**
 * Unit tests for the dotalix-backup plugin pure functions.
 *
 * @package DotalixSite
 */

use Brain\Monkey;
use Brain\Monkey\Functions;
use PHPUnit\Framework\TestCase;

final class DotalixBackupTest extends TestCase {

	private string $tmpdir;

	protected function setUp(): void {
		parent::setUp();
		Monkey\setUp();
		Functions\when( 'wp_delete_file' )->alias(
			static fn( string $file ) => file_exists( $file ) ? unlink( $file ) : false
		);

		$this->tmpdir = sys_get_temp_dir() . '/dotalix-backup-test-' . uniqid();
		mkdir( $this->tmpdir, 0777, true );
	}

	protected function tearDown(): void {
		if ( is_dir( $this->tmpdir ) ) {
			dotalix_backup_remove_tree( $this->tmpdir );
		}
		Monkey\tearDown();
		parent::tearDown();
	}

	private function touch_backup( string $name ): void {
		file_put_contents( $this->tmpdir . '/' . $name, 'fake-archive' );
	}

	public function test_valid_backup_filenames_are_accepted(): void {
		$this->assertTrue( dotalix_backup_is_valid_filename( 'dotalix-backup-20261214-153022.zip' ) );
		$this->assertTrue( dotalix_backup_is_valid_filename( 'dotalix-backup-20261214-153022-a1b2.zip' ) );
	}

	public function test_path_traversal_and_foreign_filenames_are_rejected(): void {
		$this->assertFalse( dotalix_backup_is_valid_filename( '../dotalix-backup-20261214-153022.zip' ) );
		$this->assertFalse( dotalix_backup_is_valid_filename( 'dotalix-backup-20261214-153022.zip/../../etc/passwd' ) );
		$this->assertFalse( dotalix_backup_is_valid_filename( 'wp-config.php' ) );
		$this->assertFalse( dotalix_backup_is_valid_filename( 'dotalix-backup-20261214-153022.sql' ) );
		$this->assertFalse( dotalix_backup_is_valid_filename( '' ) );
		$this->assertFalse( dotalix_backup_is_valid_filename( null ) );
	}

	public function test_sql_string_escapes_quotes_backslashes_and_null_bytes(): void {
		$this->assertSame( "'it\\'s'", dotalix_backup_sql_string( "it's" ) );
		$this->assertSame( "'a\\\\b'", dotalix_backup_sql_string( 'a\\b' ) );
		$this->assertSame( "'a\\0b'", dotalix_backup_sql_string( "a\0b" ) );
		$this->assertSame( 'NULL', dotalix_backup_sql_string( null ) );
		$this->assertSame( "'42'", dotalix_backup_sql_string( '42' ) );
	}

	public function test_list_returns_newest_first_and_ignores_foreign_files(): void {
		$this->touch_backup( 'dotalix-backup-20261201-100000.zip' );
		$this->touch_backup( 'dotalix-backup-20261214-153022.zip' );
		$this->touch_backup( 'dotalix-backup-20261210-090000.zip' );
		$this->touch_backup( 'not-a-backup.zip' );
		$this->touch_backup( 'index.php' );

		$backups = dotalix_backup_list( $this->tmpdir );

		$this->assertCount( 3, $backups );
		$this->assertSame( 'dotalix-backup-20261214-153022.zip', $backups[0]['filename'] );
		$this->assertSame( 'dotalix-backup-20261210-090000.zip', $backups[1]['filename'] );
		$this->assertSame( 'dotalix-backup-20261201-100000.zip', $backups[2]['filename'] );
		$this->assertSame( strlen( 'fake-archive' ), $backups[0]['size'] );
	}

	public function test_list_on_missing_directory_returns_empty_array(): void {
		$this->assertSame( array(), dotalix_backup_list( $this->tmpdir . '/missing' ) );
	}

	public function test_prune_keeps_only_the_newest_backups(): void {
		for ( $i = 1; $i <= 12; $i++ ) {
			$this->touch_backup( sprintf( 'dotalix-backup-202612%02d-100000.zip', $i ) );
		}

		$deleted  = dotalix_backup_prune( 10, $this->tmpdir );
		$remaining = dotalix_backup_list( $this->tmpdir );

		$this->assertSame( 2, $deleted );
		$this->assertCount( 10, $remaining );
		$this->assertSame( 'dotalix-backup-20261212-100000.zip', $remaining[0]['filename'] );
		$this->assertSame( 'dotalix-backup-20261203-100000.zip', $remaining[9]['filename'] );
		$this->assertFileDoesNotExist( $this->tmpdir . '/dotalix-backup-20261201-100000.zip' );
		$this->assertFileDoesNotExist( $this->tmpdir . '/dotalix-backup-20261202-100000.zip' );
	}

	public function test_prune_with_fewer_backups_than_retention_deletes_nothing(): void {
		$this->touch_backup( 'dotalix-backup-20261214-153022.zip' );

		$this->assertSame( 0, dotalix_backup_prune( 10, $this->tmpdir ) );
		$this->assertCount( 1, dotalix_backup_list( $this->tmpdir ) );
	}

	public function test_delete_rejects_invalid_filenames(): void {
		$this->assertFalse( dotalix_backup_delete( '../../wp-config.php', $this->tmpdir ) );
		$this->assertFalse( dotalix_backup_delete( 'other.zip', $this->tmpdir ) );
	}

	public function test_delete_removes_a_valid_backup(): void {
		$this->touch_backup( 'dotalix-backup-20261214-153022.zip' );

		$this->assertTrue( dotalix_backup_delete( 'dotalix-backup-20261214-153022.zip', $this->tmpdir ) );
		$this->assertFileDoesNotExist( $this->tmpdir . '/dotalix-backup-20261214-153022.zip' );
		$this->assertFalse( dotalix_backup_delete( 'dotalix-backup-20261214-153022.zip', $this->tmpdir ) );
	}

	private function statements( string $sql ): array {
		$path = $this->tmpdir . '/dump.sql';
		file_put_contents( $path, $sql );
		return iterator_to_array( dotalix_backup_statements( $path ), false );
	}

	public function test_statements_split_semicolons_outside_strings(): void {
		$dump = "-- header\n"
			. "SET NAMES utf8mb4;\n"
			. "DROP TABLE IF EXISTS `t`;\n"
			. "INSERT INTO `t` VALUES ('a;b'), ('x;\\'y');\n"
			. "# comment line\n"
			. "INSERT INTO `t` VALUES ('tail')\n";

		$out = $this->statements( $dump );

		$this->assertCount( 4, $out );
		$this->assertSame( 'SET NAMES utf8mb4', $out[0] );
		$this->assertSame( 'DROP TABLE IF EXISTS `t`', $out[1] );
		$this->assertSame( "INSERT INTO `t` VALUES ('a;b'), ('x;\\'y')", $out[2] );
		$this->assertSame( "INSERT INTO `t` VALUES ('tail')", $out[3] );
	}

	public function test_statements_keep_newlines_inside_values(): void {
		$dump = "INSERT INTO `t` VALUES ('line1;\nline2'), ('ok');\n";

		$out = $this->statements( $dump );

		$this->assertCount( 1, $out );
		$this->assertStringContainsString( "line1;\nline2", $out[0] );
	}

	public function test_statements_empty_file_yields_nothing(): void {
		$this->assertSame( array(), $this->statements( "-- only comments\n# nothing\n" ) );
		$this->assertSame( array(), iterator_to_array( dotalix_backup_statements( $this->tmpdir . '/missing.sql' ), false ) );
	}

	public function test_sync_tree_copies_and_mirrors(): void {
		Functions\when( 'wp_normalize_path' )->alias(
			static fn( string $p ) => str_replace( '\\', '/', $p )
		);
		Functions\when( 'wp_mkdir_p' )->alias(
			static function ( string $d ) {
				if ( ! is_dir( $d ) ) {
					mkdir( $d, 0777, true );
				}
				return true;
			}
		);

		$source = $this->tmpdir . '/src';
		$target = $this->tmpdir . '/dst';
		mkdir( $source . '/themes/t', 0777, true );
		mkdir( $target . '/plugins/old/nested', 0777, true );
		mkdir( $target . '/dotalix-backups', 0777, true );

		file_put_contents( $source . '/themes/t/style.css', 'new' );
		file_put_contents( $source . '/index.php', 'x' );
		file_put_contents( $target . '/themes/t/style.css', 'old' );
		file_put_contents( $target . '/stale.php', 'x' );
		file_put_contents( $target . '/plugins/old/nested/f.php', 'x' );
		file_put_contents( $target . '/dotalix-backups/keep.zip', 'x' );

		$stats = dotalix_backup_sync_tree( $source, $target, array( 'dotalix-backups' ) );

		$this->assertSame( 2, $stats['copied'] );
		$this->assertSame( 2, $stats['removed'] );
		$this->assertSame( 'new', file_get_contents( $target . '/themes/t/style.css' ) );
		$this->assertFileExists( $target . '/index.php' );
		$this->assertFileDoesNotExist( $target . '/stale.php' );
		$this->assertFileDoesNotExist( $target . '/plugins/old/nested/f.php' );
		$this->assertFileExists( $target . '/dotalix-backups/keep.zip' );
	}
}
