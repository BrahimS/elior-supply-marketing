<?php
/**
 * WP-CLI: wp dotalix seed
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Seeds pages, testimonials, FAQ entries and menus from seed-data.json.
 */
class Dotalix_Seed_Command {

	/**
	 * Import the static landing content. Idempotent: existing published entries are kept as-is.
	 *
	 * ## OPTIONS
	 *
	 * [--force]
	 * : Overwrite the content of existing entries.
	 *
	 * ## EXAMPLES
	 *
	 *     wp dotalix seed
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Assoc args.
	 */
	public function seed( $args, $assoc_args ): void {
		$force = ! empty( $assoc_args['force'] );
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local file.
		$data = json_decode( (string) file_get_contents( dirname( __DIR__ ) . '/seed-data.json' ), true );
		if ( ! is_array( $data ) ) {
			WP_CLI::error( 'seed-data.json is missing or invalid.' );
		}

		$front_id = $this->upsert( 'page', 'accueil', 'Accueil', '', 0, $force );
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );

		foreach ( $data['pages'] as $i => $page ) {
			$id = $this->upsert( 'page', $page['slug'], $page['title'], $page['content'], $i + 1, $force );
			if ( 'politique-de-confidentialite' === $page['slug'] ) {
				update_option( 'wp_page_for_privacy_policy', $id );
			}
		}

		foreach ( $data['testimonials'] as $i => $t ) {
			$id = $this->upsert( 'dotalix_temoignage', 'temoignage-' . sanitize_title( $t['initials'] ), $t['name'], $t['quote'], $i, $force );
			update_post_meta( $id, '_dotalix_role', $t['role'] );
			update_post_meta( $id, '_dotalix_initials', $t['initials'] );
			update_post_meta( $id, '_dotalix_avatar', $t['avatar'] );
			update_post_meta( $id, '_dotalix_pending', $t['pending'] ? '1' : '' );
		}

		foreach ( $data['faq'] as $i => $item ) {
			$this->upsert( 'dotalix_faq', sanitize_title( $item['question'] ), $item['question'], $item['answer'], $i, $force );
		}

		$this->seed_menus();
		$this->draft_default_pages();

		WP_CLI::success(
			sprintf( 'Seeded %d pages, %d testimonials, %d FAQ entries.', count( $data['pages'] ) + 1, count( $data['testimonials'] ), count( $data['faq'] ) )
		);
	}

	/**
	 * Create or (when unpublished / forced) update a post by slug.
	 *
	 * @param string $type    Post type.
	 * @param string $slug    Slug.
	 * @param string $title   Title.
	 * @param string $content Content.
	 * @param int    $order   menu_order.
	 * @param bool   $force   Overwrite existing content.
	 */
	private function upsert( string $type, string $slug, string $title, string $content, int $order, bool $force ): int {
		$existing = get_posts(
			array(
				'post_type'   => $type,
				'name'        => $slug,
				'post_status' => 'any',
				'numberposts' => 1,
			)
		);
		$postarr  = array(
			'post_type'    => $type,
			'post_name'    => $slug,
			'post_title'   => $title,
			'post_content' => $content,
			'post_status'  => 'publish',
			'menu_order'   => $order,
		);

		if ( $existing ) {
			$is_default_privacy_page = 'page' === $type && false !== strpos( (string) $existing[0]->post_content, 'privacy-policy-tutorial' );
			if ( 'publish' === $existing[0]->post_status && ! $force && ! $is_default_privacy_page ) {
				return (int) $existing[0]->ID;
			}
			$postarr['ID'] = $existing[0]->ID;
		}

		$id = wp_insert_post( wp_slash( $postarr ), true );
		if ( is_wp_error( $id ) ) {
			WP_CLI::error( $id->get_error_message() );
		}
		return (int) $id;
	}


	/**
	 * Keep WordPress placeholder and accidental duplicate pages out of the public site.
	 */
	private function draft_default_pages(): void {
		foreach ( array( 'page-d-exemple', 'sample-page', 'politique-de-confidentialite-2' ) as $slug ) {
			$pages = get_posts(
				array(
					'post_type'   => 'page',
					'name'        => $slug,
					'post_status' => 'publish',
					'numberposts' => 1,
				)
			);
			if ( $pages ) {
				wp_update_post(
					array(
						'ID'          => (int) $pages[0]->ID,
						'post_status' => 'draft',
					)
				);
			}
		}
	}

	/**
	 * Create the anchor menus and assign them if the locations are empty.
	 */
	private function seed_menus(): void {
		$items     = array(
			'solution'        => 'La solution',
			'fonctionnalites' => 'Fonctionnalités',
			'demonstration'   => 'Démonstration',
			'faq'             => 'FAQ',
		);
		$locations = (array) get_theme_mod( 'nav_menu_locations', array() );

		foreach ( array(
			'primary' => 'Navigation principale',
			'footer'  => 'Pied de page — Explorer',
		) as $location => $name ) {
			if ( ! empty( $locations[ $location ] ) ) {
				continue;
			}
			$menu = wp_get_nav_menu_object( $name );
			if ( $menu ) {
				$menu_id = (int) $menu->term_id;
			} else {
				$menu_id = (int) wp_create_nav_menu( $name );
				foreach ( $items as $anchor => $label ) {
					wp_update_nav_menu_item(
						$menu_id,
						0,
						array(
							'menu-item-title'  => $label,
							'menu-item-url'    => '#' . $anchor,
							'menu-item-type'   => 'custom',
							'menu-item-status' => 'publish',
						)
					);
				}
			}
			$locations[ $location ] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
	}
}
