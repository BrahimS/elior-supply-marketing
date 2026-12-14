<?php
/**
 * Backup creation, listing, pruning and validation.
 *
 * @package DotalixBackup
 */

defined( 'ABSPATH' ) || exit;

// A backup module inherently requires raw schema dumps (no WordPress API exists for them)
// and streaming file writes for large archives, which WP_Filesystem cannot do.
// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.WP.AlternativeFunctions

/**
 * Number of backups kept after pruning.
 */
function dotalix_backup_retention(): int {
	return (int) apply_filters( 'dotalix_backup_retention', 10 );
}

/**
 * Directory where backups are stored (outside public reach, protected by .htaccess).
 */
function dotalix_backup_dir(): string {
	$dir = defined( 'WP_CONTENT_DIR' ) ? WP_CONTENT_DIR : ABSPATH . 'wp-content';
	return (string) apply_filters( 'dotalix_backup_dir', $dir . '/dotalix-backups' );
}

/**
 * Validate a backup file name strictly (no path traversal, expected shape).
 *
 * @param mixed $filename Candidate file name.
 */
function dotalix_backup_is_valid_filename( $filename ): bool {
	return is_string( $filename ) && 1 === preg_match( '/^dotalix-backup-\d{8}-\d{6}(?:-[a-z0-9]{4})?\.zip$/', $filename );
}

/**
 * Create the backup directory with web-access protection files.
 *
 * @param string|null $dir Target directory (defaults to the backup dir).
 * @return bool True when the directory exists and is writable.
 */
function dotalix_backup_ensure_dir( ?string $dir = null ): bool {
	$dir = null === $dir ? dotalix_backup_dir() : $dir;
	if ( ! is_dir( $dir ) && ! wp_mkdir_p( $dir ) ) {
		return false;
	}

	$htaccess = $dir . '/.htaccess';
	if ( ! file_exists( $htaccess ) ) {
		// Apache 2.4 and 2.2 syntaxes: the backup archives must never be downloadable directly.
		file_put_contents( $htaccess, "<IfModule mod_authz_core.c>\nRequire all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\nOrder allow,deny\nDeny from all\n</IfModule>\n" );
	}

	$index = $dir . '/index.php';
	if ( ! file_exists( $index ) ) {
		file_put_contents( $index, "<?php\n// Silence is golden.\n" );
	}

	return is_writable( $dir );
}

/**
 * Escape a scalar value as a single-quoted SQL string literal.
 *
 * @param mixed $value Raw database value.
 */
function dotalix_backup_sql_string( $value ): string {
	if ( null === $value ) {
		return 'NULL';
	}
	return "'" . addslashes( (string) $value ) . "'";
}

/**
 * Write a pure-PHP SQL dump of the whole database.
 *
 * @param string $target Absolute path of the .sql file to write.
 * @return bool|int Number of bytes written or false on failure.
 */
function dotalix_backup_dump_database( string $target ) {
	global $wpdb;

	$handle = fopen( $target, 'wb' );
	if ( ! $handle ) {
		return false;
	}

	fwrite(
		$handle,
		sprintf(
			"-- Dotalix database backup\n-- Site: %s\n-- Date: %s\n\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n",
			home_url( '/' ),
			gmdate( 'c' )
		)
	);

	$tables = $wpdb->get_col( 'SHOW TABLES' );
	foreach ( (array) $tables as $table ) {
		// Table names come from the server itself; strip backticks defensively before quoting.
		$table_sql = '`' . str_replace( '`', '', (string) $table ) . '`';
		$create    = $wpdb->get_row( "SHOW CREATE TABLE {$table_sql}", ARRAY_N ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		if ( ! $create || empty( $create[1] ) ) {
			continue;
		}

		fwrite( $handle, "\nDROP TABLE IF EXISTS {$table_sql};\n" . $create[1] . ";\n\n" );

		$offset = 0;
		$batch  = 500;
		do {
			$rows = $wpdb->get_results(
				"SELECT * FROM {$table_sql} LIMIT {$batch} OFFSET {$offset}", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
				ARRAY_N
			);
			foreach ( (array) $rows as $row ) {
				$values = array_map( 'dotalix_backup_sql_string', $row );
				fwrite( $handle, "INSERT INTO {$table_sql} VALUES (" . implode( ', ', $values ) . ");\n" );
			}
			$row_count = is_array( $rows ) ? count( $rows ) : 0;
			$offset   += $batch;
		} while ( $row_count === $batch );
	}

	fwrite( $handle, "\nSET FOREIGN_KEY_CHECKS=1;\n" );
	fclose( $handle );

	return filesize( $target );
}

/**
 * Recursively add a directory to a zip archive.
 *
 * @param ZipArchive $zip       Open archive.
 * @param string     $source    Absolute directory path.
 * @param string     $zip_path  Prefix inside the archive.
 * @param string     $exclude   Absolute directory path to skip.
 * @return int Number of files added.
 */
function dotalix_backup_zip_directory( ZipArchive $zip, string $source, string $zip_path, string $exclude ): int {
	$added   = 0;
	$exclude = trailingslashit( wp_normalize_path( $exclude ) );

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $source, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::SELF_FIRST
	);

	foreach ( $iterator as $item ) {
		$path = wp_normalize_path( $item->getPathname() );
		if ( str_starts_with( trailingslashit( $path ), $exclude ) || $item->isLink() ) {
			continue;
		}
		$relative = $zip_path . substr( $path, strlen( wp_normalize_path( $source ) ) );
		if ( $item->isDir() ) {
			$zip->addEmptyDir( $relative );
		} elseif ( $item->isFile() && $item->isReadable() ) {
			if ( $zip->addFile( $path, $relative ) ) {
				++$added;
			}
		}
	}

	return $added;
}

/**
 * Create a full backup archive (database dump + wp-content files).
 *
 * @return array|WP_Error Backup metadata on success.
 */
function dotalix_backup_create() {
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'dotalix_backup_no_zip', __( 'L’extension PHP zip est requise pour créer une sauvegarde.', 'dotalix' ) );
	}

	$dir = dotalix_backup_dir();
	if ( ! dotalix_backup_ensure_dir( $dir ) ) {
		return new WP_Error( 'dotalix_backup_dir', __( 'Le dossier de sauvegarde n’est pas accessible en écriture.', 'dotalix' ) );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$timestamp = gmdate( 'Ymd-His' );
	$filename  = "dotalix-backup-{$timestamp}.zip";
	if ( file_exists( $dir . '/' . $filename ) ) {
		$filename = "dotalix-backup-{$timestamp}-" . substr( wp_generate_password( 4, false, false ), 0, 4 ) . '.zip';
	}
	$target = $dir . '/' . $filename;

	$sql_file = $dir . '/.database-' . $timestamp . '.sql';
	$dumped   = dotalix_backup_dump_database( $sql_file );
	if ( false === $dumped ) {
		return new WP_Error( 'dotalix_backup_dump', __( 'L’export de la base de données a échoué.', 'dotalix' ) );
	}

	$zip = new ZipArchive();
	if ( true !== $zip->open( $target, ZipArchive::CREATE | ZipArchive::OVERWRITE ) ) {
		wp_delete_file( $sql_file );
		return new WP_Error( 'dotalix_backup_zip', __( 'Impossible de créer l’archive zip.', 'dotalix' ) );
	}

	$zip->addFile( $sql_file, 'database.sql' );
	$zip->setArchiveComment( 'Dotalix backup ' . gmdate( 'c' ) . ' — ' . home_url( '/' ) );

	$content_dir = defined( 'WP_CONTENT_DIR' ) ? WP_CONTENT_DIR : ABSPATH . 'wp-content';
	$files       = dotalix_backup_zip_directory( $zip, $content_dir, 'wp-content', $dir );

	$zip->close();
	wp_delete_file( $sql_file );

	clearstatcache();
	$backup = array(
		'filename' => $filename,
		'path'     => $target,
		'size'     => (int) filesize( $target ),
		'files'    => $files,
		'date'     => $timestamp,
	);

	dotalix_backup_prune( dotalix_backup_retention(), $dir );

	return $backup;
}

/**
 * List existing backups, newest first.
 *
 * @param string|null $dir Directory to scan (defaults to the backup dir).
 * @return array<int,array<string,mixed>>
 */
function dotalix_backup_list( ?string $dir = null ): array {
	$dir = null === $dir ? dotalix_backup_dir() : $dir;
	if ( ! is_dir( $dir ) ) {
		return array();
	}

	$backups = array();
	foreach ( (array) glob( $dir . '/dotalix-backup-*.zip' ) as $path ) {
		$filename = basename( $path );
		if ( ! dotalix_backup_is_valid_filename( $filename ) ) {
			continue;
		}
		$backups[] = array(
			'filename' => $filename,
			'path'     => $path,
			'size'     => (int) filesize( $path ),
			'date'     => substr( $filename, strlen( 'dotalix-backup-' ), 15 ),
		);
	}

	usort(
		$backups,
		static fn( array $a, array $b ): int => strcmp( $b['filename'], $a['filename'] )
	);

	return $backups;
}

/**
 * Delete old backups beyond the retention count.
 *
 * @param int         $keep Number of backups to keep.
 * @param string|null $dir  Directory to prune (defaults to the backup dir).
 * @return int Number of deleted archives.
 */
function dotalix_backup_prune( int $keep = 10, ?string $dir = null ): int {
	$backups = dotalix_backup_list( $dir );
	$deleted = 0;
	foreach ( array_slice( $backups, max( 0, $keep ) ) as $backup ) {
		if ( file_exists( $backup['path'] ) && wp_delete_file( $backup['path'] ) !== false ) {
			++$deleted;
		}
	}
	return $deleted;
}

/**
 * Delete one backup after strict filename validation.
 *
 * @param string      $filename Backup file name.
 * @param string|null $dir      Backup directory (defaults to the backup dir).
 */
function dotalix_backup_delete( string $filename, ?string $dir = null ): bool {
	if ( ! dotalix_backup_is_valid_filename( $filename ) ) {
		return false;
	}
	$dir  = null === $dir ? dotalix_backup_dir() : $dir;
	$path = $dir . '/' . $filename;
	return file_exists( $path ) && false !== wp_delete_file( $path );
}
