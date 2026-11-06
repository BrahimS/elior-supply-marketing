<?php
/**
 * Custom post types: testimonials and FAQ entries.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

const DOTALIX_SITE_AVATARS = array( 'teal', 'amber', 'blue' );

/**
 * Register dotalix_temoignage and dotalix_faq (admin only, classic editor).
 */
function dotalix_site_register_post_types(): void {
	register_post_type(
		'dotalix_temoignage',
		array(
			'labels'        => array(
				'name'          => __( 'Témoignages', 'dotalix' ),
				'singular_name' => __( 'Témoignage', 'dotalix' ),
				'add_new_item'  => __( 'Ajouter un témoignage', 'dotalix' ),
				'edit_item'     => __( 'Modifier le témoignage', 'dotalix' ),
				'all_items'     => __( 'Tous les témoignages', 'dotalix' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => false,
			'menu_position' => 21,
			'menu_icon'     => 'dashicons-format-quote',
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
		)
	);

	register_post_type(
		'dotalix_faq',
		array(
			'labels'        => array(
				'name'          => __( 'FAQ', 'dotalix' ),
				'singular_name' => __( 'Question', 'dotalix' ),
				'add_new_item'  => __( 'Ajouter une question', 'dotalix' ),
				'edit_item'     => __( 'Modifier la question', 'dotalix' ),
				'all_items'     => __( 'Toutes les questions', 'dotalix' ),
			),
			'public'        => false,
			'show_ui'       => true,
			'show_in_rest'  => false,
			'menu_position' => 22,
			'menu_icon'     => 'dashicons-editor-help',
			'supports'      => array( 'title', 'editor', 'page-attributes' ),
		)
	);
}

/**
 * Title placeholders.
 *
 * @param string  $placeholder Default placeholder.
 * @param WP_Post $post        Current post.
 */
function dotalix_site_title_placeholder( $placeholder, $post ): string {
	if ( 'dotalix_temoignage' === $post->post_type ) {
		return __( 'Nom de l’auteur', 'dotalix' );
	}
	if ( 'dotalix_faq' === $post->post_type ) {
		return __( 'Question', 'dotalix' );
	}
	return (string) $placeholder;
}

/**
 * Sanitize testimonial meta coming from the edit screen.
 *
 * @param array $input Raw values.
 * @return array{_dotalix_role:string,_dotalix_initials:string,_dotalix_avatar:string,_dotalix_pending:string}
 */
function dotalix_site_sanitize_testimonial_meta( array $input ): array {
	$avatar = isset( $input['avatar'] ) ? (string) $input['avatar'] : '';
	return array(
		'_dotalix_role'     => sanitize_text_field( (string) ( $input['role'] ?? '' ) ),
		'_dotalix_initials' => mb_strtoupper( mb_substr( sanitize_text_field( (string) ( $input['initials'] ?? '' ) ), 0, 3 ) ),
		'_dotalix_avatar'   => in_array( $avatar, DOTALIX_SITE_AVATARS, true ) ? $avatar : 'teal',
		'_dotalix_pending'  => empty( $input['pending'] ) ? '' : '1',
	);
}

/**
 * Register the testimonial details meta box.
 */
function dotalix_site_add_meta_boxes(): void {
	add_meta_box( 'dotalix_temoignage_details', __( 'Détails du témoignage', 'dotalix' ), 'dotalix_site_render_testimonial_box', 'dotalix_temoignage', 'normal', 'high' );
}

/**
 * Render the testimonial details meta box.
 *
 * @param WP_Post $post Current post.
 */
function dotalix_site_render_testimonial_box( $post ): void {
	wp_nonce_field( 'dotalix_temoignage_save', 'dotalix_temoignage_nonce' );
	$role     = (string) get_post_meta( $post->ID, '_dotalix_role', true );
	$initials = (string) get_post_meta( $post->ID, '_dotalix_initials', true );
	$avatar   = (string) get_post_meta( $post->ID, '_dotalix_avatar', true );
	$pending  = (bool) get_post_meta( $post->ID, '_dotalix_pending', true );
	?>
	<p>
		<label for="dotalix-role"><strong><?php esc_html_e( 'Fonction · établissement', 'dotalix' ); ?></strong></label><br>
		<input type="text" id="dotalix-role" name="dotalix_temoignage[role]" value="<?php echo esc_attr( $role ); ?>" class="widefat">
	</p>
	<p>
		<label for="dotalix-initials"><strong><?php esc_html_e( 'Initiales (avatar)', 'dotalix' ); ?></strong></label><br>
		<input type="text" id="dotalix-initials" name="dotalix_temoignage[initials]" value="<?php echo esc_attr( $initials ); ?>" maxlength="3" size="4">
	</p>
	<p>
		<label for="dotalix-avatar"><strong><?php esc_html_e( 'Couleur de l’avatar', 'dotalix' ); ?></strong></label><br>
		<select id="dotalix-avatar" name="dotalix_temoignage[avatar]">
			<?php foreach ( DOTALIX_SITE_AVATARS as $color ) : ?>
				<option value="<?php echo esc_attr( $color ); ?>" <?php selected( $avatar, $color ); ?>><?php echo esc_html( $color ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label><input type="checkbox" name="dotalix_temoignage[pending]" value="1" <?php checked( $pending ); ?>> <?php esc_html_e( 'Témoignage en cours de collecte (affiche le libellé « en attente »)', 'dotalix' ); ?></label>
	</p>
	<?php
}

/**
 * Save testimonial meta.
 *
 * @param int $post_id Post ID.
 */
function dotalix_site_save_testimonial_meta( int $post_id ): void {
	if ( ! isset( $_POST['dotalix_temoignage_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dotalix_temoignage_nonce'] ) ), 'dotalix_temoignage_save' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized in dotalix_site_sanitize_testimonial_meta().
	$raw = isset( $_POST['dotalix_temoignage'] ) && is_array( $_POST['dotalix_temoignage'] ) ? wp_unslash( $_POST['dotalix_temoignage'] ) : array();
	foreach ( dotalix_site_sanitize_testimonial_meta( $raw ) as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}
}
