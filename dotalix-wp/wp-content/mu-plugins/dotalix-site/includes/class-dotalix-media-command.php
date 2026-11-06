<?php
/**
 * WP-CLI: import the theme images into the Media Library.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * `wp dotalix import-media`.
 */
class Dotalix_Media_Command {

	/**
	 * Imports the theme images into the Media Library and points the Accueil image fields to them.
	 *
	 * Idempotent: each attachment remembers its theme asset (`_dotalix_asset` meta), so
	 * running the command again reuses existing attachments.
	 *
	 * ## EXAMPLES
	 *
	 *     wp dotalix import-media
	 *
	 * @when after_wp_load
	 */
	public function __invoke(): void {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$schema = dotalix_site_home_schema();
		$values = array();
		foreach ( array_keys( $schema ) as $section_id ) {
			$values[ $section_id ] = dotalix_home_section( $section_id );
		}

		foreach ( $schema as $section_id => $section ) {
			foreach ( $section['fields'] as $key => $field ) {
				if ( 'image' === $field['type'] ) {
					$values[ $section_id ][ $key ] = $this->link( $values[ $section_id ][ $key ], $this->alt_for( $values[ $section_id ], $key ) );
				}
				if ( 'repeater' !== $field['type'] ) {
					continue;
				}
				foreach ( $values[ $section_id ][ $key ] as $index => $row ) {
					foreach ( $field['fields'] as $sub_key => $sub_field ) {
						if ( 'image' === $sub_field['type'] ) {
							$values[ $section_id ][ $key ][ $index ][ $sub_key ] = $this->link( $row[ $sub_key ], $this->alt_for( $row, $sub_key ) );
						}
					}
				}
			}
		}

		$images = glob( get_theme_file_path( 'assets/images/*.{webp,png,jpg,jpeg}' ), GLOB_BRACE );
		foreach ( $images ? $images : array() as $file ) {
			if ( ! preg_match( '/-(800|1200)w\.[a-z]+$/', $file ) ) {
				$this->attachment_for( 'images/' . basename( $file ), '' );
			}
		}

		update_option( DOTALIX_HOME_OPTION, $values );
		WP_CLI::success( 'Theme images are in the Media Library and linked from Accueil.' );
	}

	/**
	 * Alt text paired with an image field ("<key>_alt" or "alt").
	 *
	 * @param array  $values Sibling values.
	 * @param string $key    Image field key.
	 */
	private function alt_for( array $values, string $key ): string {
		return (string) ( $values[ $key . '_alt' ] ?? $values['alt'] ?? '' );
	}

	/**
	 * Replace a theme asset path by its attachment ID.
	 *
	 * @param mixed  $value Image value.
	 * @param string $alt   Alt text.
	 * @return mixed
	 */
	private function link( $value, string $alt ) {
		if ( '' === (string) $value || is_numeric( $value ) ) {
			return $value;
		}
		$id = $this->attachment_for( (string) $value, $alt );
		return $id ? $id : $value;
	}

	/**
	 * Attachment for a theme asset, imported on first use.
	 *
	 * @param string $path Asset path relative to the theme assets folder.
	 * @param string $alt  Alt text.
	 */
	private function attachment_for( string $path, string $alt ): int {
		static $cache = array();
		if ( isset( $cache[ $path ] ) ) {
			return $cache[ $path ];
		}

		$existing = get_posts(
			array(
				'post_type'   => 'attachment',
				'post_status' => 'inherit',
				'numberposts' => 1,
				'fields'      => 'ids',
				'meta_key'    => '_dotalix_asset', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- CLI only.
				'meta_value'  => $path, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- CLI only.
			)
		);
		$id       = $existing ? (int) $existing[0] : 0;

		if ( ! $id ) {
			$file = get_theme_file_path( 'assets/' . $path );
			if ( ! is_readable( $file ) ) {
				WP_CLI::warning( "Missing asset: $path" );
				return 0;
			}
			$tmp = wp_tempnam( basename( $file ) );
			copy( $file, $tmp );
			$title = ucfirst( str_replace( '-', ' ', pathinfo( $file, PATHINFO_FILENAME ) ) );
			$id    = media_handle_sideload(
				array(
					'name'     => basename( $file ),
					'tmp_name' => $tmp,
				),
				0,
				$title
			);
			if ( is_wp_error( $id ) ) {
				wp_delete_file( $tmp );
				WP_CLI::warning( "$path: " . $id->get_error_message() );
				return 0;
			}
			update_post_meta( $id, '_dotalix_asset', $path );
			WP_CLI::log( "Imported $path (#$id)" );
		}

		if ( '' !== $alt && '' === (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		}
		$cache[ $path ] = $id;
		return $id;
	}
}
