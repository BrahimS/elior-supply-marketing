<?php
/**
 * Backup restoration: extract an archive, replay the SQL dump and mirror
 * wp-content back to its saved state.
 *
 * @package DotalixBackup
 */

defined( 'ABSPATH' ) || exit;

// Same rationale as backup.php: raw SQL replay and streaming file trees have no
// WordPress API equivalent.
// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.WP.AlternativeFunctions

/**
 * Directories at the top level of wp-content that a restore never touches.
 *
 * @return string[]
 */
function dotalix_backup_restore_preserved(): array {
	return array( 'dotalix-backups' );
}

/**
 * Yield SQL statements from a dump file, one at a time.
 *
 * Splitting is quote-aware because INSERT values may contain newlines and
 * semicolons; comment lines (`--`, `#`) are skipped at statement boundaries.
 *
 * @param string $path Absolute path of the .sql file.
 * @return Generator<string>
 */
function dotalix_backup_statements( string $path ): Generator {
	$handle = fopen( $path, 'rb' );
	if ( ! $handle ) {
		return;
	}

	$statement = '';
	$in_string = false;
	$escape    = false;

	while ( false !== ( $line = fgets( $handle ) ) ) {
		if ( ! $in_string && '' === trim( $statement ) && preg_match( '/^\s*(--|#)/', $line ) ) {
			continue;
		}
		$len = strlen( $line );
		for ( $i = 0; $i < $len; $i++ ) {
			$char = $line[ $i ];
			if ( $in_string ) {
				$statement .= $char;
				if ( $escape ) {
					$escape = false;
				} elseif ( '\\' === $char ) {
					$escape = true;
				} elseif ( "'" === $char ) {
					$in_string = false;
				}
				continue;
			}
			if ( "'" === $char ) {
				$in_string = true;
				$statement .= $char;
			} elseif ( ';' === $char ) {
				$sql       = trim( $statement );
				$statement = '';
				if ( '' !== $sql ) {
					yield $sql;
				}
			} else {
				$statement .= $char;
			}
		}
	}

	$tail = trim( $statement );
	if ( '' !== $tail ) {
		yield $tail;
	}
	fclose( $handle );
}

/**
 * Execute every statement of a database.sql dump.
 *
 * @param string $path Absolute path of the .sql file.
 * @return int|WP_Error Number of executed statements.
 */
function dotalix_backup_execute_sql( string $path ) {
	global $wpdb;

	$executed = 0;
	foreach ( dotalix_backup_statements( $path ) as $sql ) {
		if ( false === $wpdb->query( $sql ) ) {
			return new WP_Error(
				'dotalix_backup_restore_sql',
				sprintf(
					/* translators: %1$s: SQL error, %2$s: failing statement excerpt. */
					__( 'Erreur SQL : %1$s — requête : %2$s…', 'dotalix' ),
					$wpdb->last_error,
					substr( $sql, 0, 120 )
				)
			);
		}
		++$executed;
	}

	if ( 0 === $executed ) {
		return new WP_Error( 'dotalix_backup_restore_empty', __( 'Le dump SQL de la sauvegarde est vide.', 'dotalix' ) );
	}
	return $executed;
}

/**
 * Recursively delete a directory tree.
 *
 * @param string $dir Absolute directory path.
 */
function dotalix_backup_remove_tree( string $dir ): void {
	if ( ! is_dir( $dir ) ) {
		return;
	}
	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $dir, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	foreach ( $iterator as $item ) {
		if ( $item->isDir() && ! $item->isLink() ) {
			rmdir( $item->getPathname() );
		} else {
			unlink( $item->getPathname() );
		}
	}
	rmdir( $dir );
}

/**
 * Mirror a source tree over a target: copy everything from source and remove
 * target files absent from source (preserved top-level names excepted).
 *
 * @param string   $source   Absolute source directory.
 * @param string   $target   Absolute target directory.
 * @param string[] $preserve Top-level names in target never deleted.
 * @return array{copied:int,removed:int}
 */
function dotalix_backup_sync_tree( string $source, string $target, array $preserve = array() ): array {
	$stats      = array(
		'copied'  => 0,
		'removed' => 0,
	);
	$source     = trailingslashit( wp_normalize_path( $source ) );
	$target     = trailingslashit( wp_normalize_path( $target ) );
	$first_pass = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $source, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::SELF_FIRST
	);

	foreach ( $first_pass as $item ) {
		$rel  = substr( wp_normalize_path( $item->getPathname() ), strlen( $source ) );
		$dest = $target . $rel;
		if ( $item->isDir() ) {
			wp_mkdir_p( $dest );
		} elseif ( $item->isFile() && copy( $item->getPathname(), $dest ) ) {
			++$stats['copied'];
		}
	}

	$second_pass = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator( $target, FilesystemIterator::SKIP_DOTS ),
		RecursiveIteratorIterator::CHILD_FIRST
	);
	$stale_dirs  = array();
	foreach ( $second_pass as $item ) {
		$rel = substr( wp_normalize_path( $item->getPathname() ), strlen( $target ) );
		$top = strtok( $rel, '/' );
		if ( in_array( $top, $preserve, true ) ) {
			continue;
		}
		if ( $item->isDir() && ! $item->isLink() ) {
			if ( ! is_dir( $source . $rel ) ) {
				$stale_dirs[] = $item->getPathname();
			}
		} elseif ( ! is_file( $source . $rel ) ) {
			if ( unlink( $item->getPathname() ) ) {
				++$stats['removed'];
			}
		}
	}
	foreach ( $stale_dirs as $stale ) {
		rmdir( $stale );
	}

	return $stats;
}

/**
 * Restore a backup archive: safety snapshot, staging extract, SQL replay and
 * wp-content mirror sync, under the .maintenance flag.
 *
 * @param string $filename Backup file name (strictly validated).
 * @return array|WP_Error Restore stats on success.
 */
function dotalix_backup_restore( string $filename ) {
	if ( ! dotalix_backup_is_valid_filename( $filename ) ) {
		return new WP_Error( 'dotalix_backup_restore_name', __( 'Fichier de sauvegarde invalide.', 'dotalix' ) );
	}
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'dotalix_backup_restore_zip', __( 'L’extension PHP zip est requise pour restaurer une sauvegarde.', 'dotalix' ) );
	}

	$dir  = dotalix_backup_dir();
	$path = $dir . '/' . $filename;
	if ( ! is_file( $path ) ) {
		return new WP_Error( 'dotalix_backup_restore_missing', __( 'Sauvegarde introuvable.', 'dotalix' ) );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}
	ignore_user_abort( true );

	$staging     = $dir . '/.restore-' . wp_generate_uuid4();
	$maintenance = ABSPATH . '.maintenance';

	try {
		// Extract to a staging directory BEFORE any destructive step.
		$zip = new ZipArchive();
		if ( true !== $zip->open( $path ) ) {
			return new WP_Error( 'dotalix_backup_restore_open', __( 'Impossible de lire l’archive zip.', 'dotalix' ) );
		}
		if ( false === $zip->statName( 'database.sql' ) ) {
			$zip->close();
			return new WP_Error( 'dotalix_backup_restore_badzip', __( 'Archive invalide : database.sql est absent.', 'dotalix' ) );
		}
		if ( true !== $zip->extractTo( $staging ) ) {
			$zip->close();
			return new WP_Error( 'dotalix_backup_restore_extract', __( 'L’extraction de l’archive a échoué.', 'dotalix' ) );
		}
		$zip->close();

		$extracted = $staging . '/wp-content';
		if ( ! is_dir( $extracted ) ) {
			return new WP_Error( 'dotalix_backup_restore_nocontent', __( 'Archive invalide : le dossier wp-content est absent.', 'dotalix' ) );
		}

		// Snapshot the CURRENT state so the restore itself can be rolled back.
		$pre = dotalix_backup_create();
		if ( is_wp_error( $pre ) ) {
			return new WP_Error(
				'dotalix_backup_restore_presize',
				__( 'Sauvegarde de sécurité impossible — restauration annulée. ', 'dotalix' ) . $pre->get_error_message()
			);
		}

		// Put the site in maintenance while data is swapped.
		file_put_contents( $maintenance, '<?php $upgrading = time();' );

		$executed = dotalix_backup_execute_sql( $staging . '/database.sql' );
		if ( is_wp_error( $executed ) ) {
			return $executed;
		}

		$content_dir = defined( 'WP_CONTENT_DIR' ) ? WP_CONTENT_DIR : ABSPATH . 'wp-content';
		$stats       = dotalix_backup_sync_tree( $extracted, $content_dir, dotalix_backup_restore_preserved() );

		wp_cache_flush();

		return array(
			'statements' => $executed,
			'copied'     => $stats['copied'],
			'removed'    => $stats['removed'],
			'safety'     => is_array( $pre ) && isset( $pre['filename'] ) ? $pre['filename'] : '',
		);
	} finally {
		wp_delete_file( $maintenance );
		dotalix_backup_remove_tree( $staging );
	}
}
