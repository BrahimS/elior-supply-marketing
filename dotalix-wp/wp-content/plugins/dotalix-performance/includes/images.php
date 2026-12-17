<?php
/**
 * WebP optimization: keep the originals and generate `<file>.webp` sidecars,
 * then swap attachment URLs to the sidecars on the front-end.
 *
 * @package DotalixPerformance
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the server image editor can write WebP.
 */
function dotalix_perf_webp_supported(): bool {
	return function_exists( 'wp_image_editor_supports' ) && wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) );
}

/**
 * Absolute paths of an attachment's full image and every generated size.
 *
 * @param int $attachment_id Attachment ID.
 * @return string[]
 */
function dotalix_perf_attachment_paths( int $attachment_id ): array {
	$file = get_attached_file( $attachment_id );
	if ( ! $file || ! is_file( $file ) ) {
		return array();
	}
	$paths    = array( $file );
	$metadata = wp_get_attachment_metadata( $attachment_id );
	if ( is_array( $metadata ) && ! empty( $metadata['sizes'] ) ) {
		$base = trailingslashit( dirname( $file ) );
		foreach ( $metadata['sizes'] as $size ) {
			if ( ! empty( $size['file'] ) ) {
				$paths[] = $base . $size['file'];
			}
		}
	}
	return array_unique( $paths );
}

/**
 * Create or refresh the `.webp` sidecar of one image file.
 *
 * @param string $path    Absolute image path.
 * @param int    $quality WebP quality (50–95).
 */
function dotalix_perf_make_webp( string $path, int $quality ): bool {
	if ( ! is_file( $path ) || ! preg_match( '/\.(jpe?g|png)$/i', $path ) ) {
		return false;
	}
	$webp = $path . '.webp';
	if ( is_file( $webp ) && filesize( $webp ) > 0 && (int) filemtime( $webp ) >= (int) filemtime( $path ) ) {
		return true;
	}
	$editor = wp_get_image_editor( $path );
	if ( is_wp_error( $editor ) ) {
		return false;
	}
	$editor->set_quality( $quality );
	return ! is_wp_error( $editor->save( $webp, 'image/webp' ) );
}

/**
 * Generate WebP sidecars for every file of an attachment.
 *
 * @param array $metadata      Attachment metadata (passed through).
 * @param int   $attachment_id Attachment ID.
 * @return array
 */
function dotalix_perf_generate_webp_sidecars( $metadata, int $attachment_id ): array {
	$settings = dotalix_perf_settings();
	if ( $settings['webp_enabled'] && dotalix_perf_webp_supported() ) {
		foreach ( dotalix_perf_attachment_paths( $attachment_id ) as $path ) {
			dotalix_perf_make_webp( $path, (int) $settings['webp_quality'] );
		}
	}
	return is_array( $metadata ) ? $metadata : array();
}

/**
 * Delete the sidecars when an attachment is removed.
 *
 * @param int $attachment_id Attachment ID.
 */
function dotalix_perf_delete_webp_sidecars( int $attachment_id ): void {
	foreach ( dotalix_perf_attachment_paths( $attachment_id ) as $path ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.unlink_unlink -- own derived file.
		is_file( $path . '.webp' ) && unlink( $path . '.webp' );
	}
}

/**
 * Map an uploads URL to its local path ('' when not a local file).
 *
 * @param string $url Candidate URL.
 */
function dotalix_perf_url_to_path( string $url ): string {
	$uploads = wp_get_upload_dir();
	$base    = (string) $uploads['baseurl'];
	if ( '' === $base || 0 !== strpos( $url, $base . '/' ) ) {
		return '';
	}
	$path = $uploads['basedir'] . substr( $url, strlen( $base ) );
	return is_file( $path ) ? $path : '';
}

/**
 * WebP URL when the sidecar exists, otherwise the original URL.
 *
 * @param string $url Image URL.
 */
function dotalix_perf_webp_url( string $url ): string {
	$path = dotalix_perf_url_to_path( $url );
	return ( '' !== $path && is_file( $path . '.webp' ) && filesize( $path . '.webp' ) > 0 ) ? $url . '.webp' : $url;
}

/**
 * Whether WebP URL rewriting applies to the current request.
 */
function dotalix_perf_webp_rewrite_enabled(): bool {
	$settings = dotalix_perf_settings();
	return ! is_admin() && ! empty( $settings['webp_enabled'] );
}

/**
 * Swap the main attachment image URL for its WebP sidecar.
 *
 * @param array|false $image Image data from wp_get_attachment_image_src().
 * @return array|false
 */
function dotalix_perf_filter_image_src( $image ) {
	if ( ! dotalix_perf_webp_rewrite_enabled() || ! is_array( $image ) || empty( $image[0] ) ) {
		return $image;
	}
	$image[0] = dotalix_perf_webp_url( (string) $image[0] );
	return $image;
}

/**
 * Swap every srcset candidate for its WebP sidecar.
 *
 * @param array $sources Srcset sources keyed by descriptor value.
 * @return array
 */
function dotalix_perf_filter_srcset( array $sources ): array {
	if ( ! dotalix_perf_webp_rewrite_enabled() ) {
		return $sources;
	}
	foreach ( $sources as $key => $source ) {
		if ( is_array( $source ) && ! empty( $source['url'] ) ) {
			$sources[ $key ]['url'] = dotalix_perf_webp_url( (string) $source['url'] );
		}
	}
	return $sources;
}

/**
 * Swap uploads image URLs written directly into post content.
 *
 * @param string $content Post content.
 */
function dotalix_perf_filter_content_images( string $content ): string {
	if ( ! dotalix_perf_webp_rewrite_enabled() || false === strpos( $content, 'wp-content/uploads/' ) ) {
		return $content;
	}
	$base = preg_quote( (string) wp_get_upload_dir()['baseurl'], '#' );
	return (string) preg_replace_callback(
		'#(' . $base . '/[^"\')\s]+?\.(?:jpe?g|png))(?![\w.])#i',
		function ( array $m ): string {
			return dotalix_perf_webp_url( $m[1] );
		},
		$content
	);
}

/**
 * IDs of JPEG/PNG attachments in the media library.
 *
 * @return int[]
 */
function dotalix_perf_convertible_attachments(): array {
	return array_map(
		'intval',
		get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'post_mime_type' => array( 'image/jpeg', 'image/png' ),
			)
		)
	);
}

/**
 * How many attachments already have a full set of WebP sidecars.
 *
 * @return array{total:int,converted:int}
 */
function dotalix_perf_webp_stats(): array {
	$total     = 0;
	$converted = 0;
	foreach ( dotalix_perf_convertible_attachments() as $id ) {
		++$total;
		$paths  = dotalix_perf_attachment_paths( $id );
		$counts = count( $paths );
		$done   = 0;
		foreach ( $paths as $path ) {
			if ( is_file( $path . '.webp' ) ) {
				++$done;
			}
		}
		if ( $counts > 0 && $done === $counts ) {
			++$converted;
		}
	}
	return array(
		'total'     => $total,
		'converted' => $converted,
	);
}

/**
 * Convert attachments to WebP within a time budget.
 *
 * @param int $budget Maximum seconds to spend.
 * @return array{processed:int,total:int}
 */
function dotalix_perf_bulk_webp( int $budget = 25 ): array {
	$ids      = dotalix_perf_convertible_attachments();
	$deadline = time() + max( 1, $budget );
	$quality  = (int) dotalix_perf_settings()['webp_quality'];
	$done     = 0;
	foreach ( $ids as $id ) {
		if ( time() >= $deadline ) {
			break;
		}
		foreach ( dotalix_perf_attachment_paths( $id ) as $path ) {
			dotalix_perf_make_webp( $path, $quality );
		}
		++$done;
	}
	return array(
		'processed' => $done,
		'total'     => count( $ids ),
	);
}
