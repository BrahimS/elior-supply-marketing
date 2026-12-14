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
		foreach ( (array) glob( $this->tmpdir . '/*' ) as $file ) {
			unlink( $file );
		}
		if ( is_dir( $this->tmpdir ) ) {
			rmdir( $this->tmpdir );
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
}
