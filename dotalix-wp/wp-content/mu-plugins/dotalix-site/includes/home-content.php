<?php
/**
 * Home page structured content.
 *
 * Each section is described by a schema file in home-schema/ (fields + defaults
 * taken from the static landing). Values are stored in the `dotalix_home` option
 * and edited from the "Accueil" admin screen.
 *
 * Field types: text, textarea, html, lines (one item per line), url, image, select, repeater.
 * Image values are an attachment ID or a theme asset path (e.g. "images/hero.webp").
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

const DOTALIX_HOME_OPTION = 'dotalix_home';

/**
 * Sections schema, keyed by section id, in file order.
 *
 * @return array<string, array{title:string, description?:string, fields:array}>
 */
function dotalix_site_home_schema(): array {
	static $schema = null;
	if ( null === $schema ) {
		$schema = array();
		$files  = glob( __DIR__ . '/home-schema/*.php' );
		sort( $files );
		foreach ( $files as $file ) {
			$section                  = require $file;
			$schema[ $section['id'] ] = $section;
		}
	}
	return $schema;
}

/**
 * Resolved values of a section (saved values over schema defaults).
 *
 * @param string $section Section id.
 * @return array<string, mixed>
 */
function dotalix_home_section( string $section ): array {
	$schema = dotalix_site_home_schema();
	if ( ! isset( $schema[ $section ] ) ) {
		return array();
	}
	$saved  = get_option( DOTALIX_HOME_OPTION, array() );
	$saved  = is_array( $saved ) && isset( $saved[ $section ] ) && is_array( $saved[ $section ] ) ? $saved[ $section ] : array();
	$values = array();

	foreach ( $schema[ $section ]['fields'] as $key => $field ) {
		$default = $field['default'] ?? ( 'repeater' === $field['type'] ? array() : '' );
		$value   = array_key_exists( $key, $saved ) ? $saved[ $key ] : $default;

		if ( 'repeater' === $field['type'] ) {
			$rows = array();
			foreach ( is_array( $value ) ? $value : array() as $row ) {
				$resolved = array();
				foreach ( $field['fields'] as $sub_key => $sub_field ) {
					$resolved[ $sub_key ] = $row[ $sub_key ] ?? ( $sub_field['default'] ?? '' );
				}
				$rows[] = $resolved;
			}
			$value = $rows;
		} elseif ( 'image' === $field['type'] && '' === $value ) {
			$value = $default;
		}
		$values[ $key ] = $value;
	}
	return $values;
}

/**
 * Single value by "section.key" path.
 *
 * @param string $path Path.
 * @return mixed
 */
function dotalix_home( string $path ) {
	list( $section, $key ) = array_pad( explode( '.', $path, 2 ), 2, '' );
	$values                = dotalix_home_section( $section );
	return $values[ $key ] ?? '';
}

/**
 * Split a "lines" value into non-empty items.
 *
 * @param mixed $value Raw value.
 * @return string[]
 */
function dotalix_lines( $value ): array {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\R/', (string) $value ) ) ) );
}

/**
 * Public URL of an image value.
 *
 * @param mixed  $value Attachment ID or theme asset path.
 * @param string $size  Attachment size.
 */
function dotalix_home_image_url( $value, string $size = 'full' ): string {
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		$url = wp_get_attachment_image_url( (int) $value, $size );
		return $url ? $url : '';
	}
	return '' === (string) $value ? '' : get_theme_file_uri( 'assets/' . $value );
}

/**
 * <img> markup for an image value.
 *
 * @param mixed    $value        Attachment ID or theme asset path.
 * @param array    $attrs        Attributes (alt, class, width, height, loading, sizes…).
 * @param string[] $asset_srcset Responsive variants of the default asset ("images/x-800.webp 800w").
 */
function dotalix_home_image( $value, array $attrs = array(), array $asset_srcset = array() ): string {
	$attrs = array_filter(
		$attrs,
		static function ( $v ) {
			return null !== $v && '' !== $v;
		}
	);
	if ( is_numeric( $value ) && (int) $value > 0 ) {
		unset( $attrs['width'], $attrs['height'] );
		return (string) wp_get_attachment_image( (int) $value, 'full', false, $attrs );
	}
	if ( '' === (string) $value ) {
		return '';
	}

	$html = '<img src="' . esc_url( dotalix_home_image_url( $value ) ) . '"';
	if ( $asset_srcset ) {
		$candidates = array();
		foreach ( $asset_srcset as $candidate ) {
			list( $path, $descriptor ) = array_pad( explode( ' ', $candidate, 2 ), 2, '' );
			$candidates[]              = trim( esc_url( get_theme_file_uri( 'assets/' . $path ) ) . ' ' . $descriptor );
		}
		$attrs['srcset'] = implode( ', ', $candidates );
	}
	foreach ( $attrs as $name => $val ) {
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $val ) . '"';
	}
	return $html . '>';
}

/**
 * Sanitize one scalar value according to its field type.
 *
 * @param array $field Field schema.
 * @param mixed $value Raw value.
 * @return string|int
 */
function dotalix_site_home_sanitize_value( array $field, $value ) {
	$value = is_scalar( $value ) ? (string) $value : '';
	switch ( $field['type'] ) {
		case 'textarea':
		case 'lines':
			return sanitize_textarea_field( $value );
		case 'html':
			return wp_kses_post( $value );
		case 'url':
			return esc_url_raw( trim( $value ) );
		case 'image':
			if ( ctype_digit( $value ) ) {
				return (int) $value;
			}
			return preg_match( '#^(images|videos|icons)/[A-Za-z0-9._/-]+$#', $value ) && ! str_contains( $value, '..' ) ? $value : '';
		case 'select':
			return array_key_exists( $value, $field['options'] ) ? $value : (string) ( $field['default'] ?? '' );
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Sanitize the whole `dotalix_home` option against the schema.
 *
 * @param mixed $input Raw option value.
 * @return array
 */
function dotalix_site_home_sanitize( $input ): array {
	$input = is_array( $input ) ? $input : array();
	$clean = array();
	foreach ( dotalix_site_home_schema() as $section_id => $section ) {
		$raw_section = isset( $input[ $section_id ] ) && is_array( $input[ $section_id ] ) ? $input[ $section_id ] : array();
		foreach ( $section['fields'] as $key => $field ) {
			$raw = $raw_section[ $key ] ?? '';
			if ( 'repeater' !== $field['type'] ) {
				$clean[ $section_id ][ $key ] = dotalix_site_home_sanitize_value( $field, $raw );
				continue;
			}
			$rows = array();
			foreach ( is_array( $raw ) ? $raw : array() as $row ) {
				if ( ! is_array( $row ) ) {
					continue;
				}
				$clean_row = array();
				foreach ( $field['fields'] as $sub_key => $sub_field ) {
					$clean_row[ $sub_key ] = dotalix_site_home_sanitize_value( $sub_field, $row[ $sub_key ] ?? '' );
				}
				$rows[] = $clean_row;
			}
			$clean[ $section_id ][ $key ] = $rows;
		}
	}
	return $clean;
}

/**
 * Register the option (editable by editors, not only admins).
 */
function dotalix_site_home_register_setting(): void {
	register_setting(
		'dotalix_home',
		DOTALIX_HOME_OPTION,
		array(
			'type'              => 'array',
			'sanitize_callback' => 'dotalix_site_home_sanitize',
			'default'           => array(),
		)
	);
}

/**
 * Capability required to save the home content.
 */
function dotalix_site_home_capability(): string {
	return 'edit_pages';
}

/**
 * "Accueil" admin menu.
 */
function dotalix_site_home_add_menu(): void {
	add_menu_page( __( 'Contenu de l’accueil', 'dotalix' ), __( 'Accueil', 'dotalix' ), 'edit_pages', 'dotalix-home', 'dotalix_site_home_render_page', 'dashicons-admin-home', 3 );
}

/**
 * Admin assets (media library + repeater script).
 *
 * @param string $hook Admin page hook.
 */
function dotalix_site_home_admin_assets( string $hook ): void {
	if ( 'toplevel_page_dotalix-home' !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'dotalix-home-admin', WPMU_PLUGIN_URL . '/dotalix-site/assets/home-admin.css', array(), '1.0.0' );
	wp_enqueue_script( 'dotalix-home-admin', WPMU_PLUGIN_URL . '/dotalix-site/assets/home-admin.js', array(), '1.0.0', true );
}

/**
 * Reset the home content to the defaults.
 */
function dotalix_site_home_reset(): void {
	check_admin_referer( 'dotalix_home_reset' );
	if ( ! current_user_can( 'edit_pages' ) ) {
		wp_die( esc_html__( 'Action non autorisée.', 'dotalix' ), 403 );
	}
	delete_option( DOTALIX_HOME_OPTION );
	wp_safe_redirect( admin_url( 'admin.php?page=dotalix-home&dotalix-reset=1' ) );
	exit;
}

/**
 * Render the "Accueil" screen.
 */
function dotalix_site_home_render_page(): void {
	?>
	<div class="wrap dx-home">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Contenu de l’accueil', 'dotalix' ); ?></h1>
		<a class="page-title-action" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Voir la page', 'dotalix' ); ?></a>
		<hr class="wp-header-end">
		<?php
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flags.
		if ( isset( $_GET['settings-updated'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Contenu enregistré.', 'dotalix' ) . '</p></div>';
		}
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display-only flags.
		if ( isset( $_GET['dotalix-reset'] ) ) {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Contenu par défaut rétabli.', 'dotalix' ) . '</p></div>';
		}
		?>
		<p class="dx-home__intro"><?php esc_html_e( 'Chaque panneau correspond à une section de la page d’accueil, dans l’ordre d’affichage. Les témoignages et la FAQ se gèrent dans leurs menus dédiés.', 'dotalix' ); ?></p>

		<form method="post" action="options.php">
			<?php settings_fields( 'dotalix_home' ); ?>
			<?php foreach ( dotalix_site_home_schema() as $section_id => $section ) : ?>
				<details class="dx-section" id="dx-<?php echo esc_attr( $section_id ); ?>">
					<summary><?php echo esc_html( $section['title'] ); ?></summary>
					<div class="dx-section__body">
						<?php if ( ! empty( $section['description'] ) ) : ?>
							<p class="description"><?php echo esc_html( $section['description'] ); ?></p>
						<?php endif; ?>
						<?php
						$dotalix_values = dotalix_home_section( $section_id );
						foreach ( $section['fields'] as $key => $field ) {
							dotalix_site_home_render_field( DOTALIX_HOME_OPTION . "[$section_id][$key]", "dx-$section_id-$key", $field, $dotalix_values[ $key ] );
						}
						?>
					</div>
				</details>
			<?php endforeach; ?>
			<?php submit_button( __( 'Enregistrer le contenu', 'dotalix' ) ); ?>
		</form>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="dx-home__reset">
			<input type="hidden" name="action" value="dotalix_home_reset">
			<?php wp_nonce_field( 'dotalix_home_reset' ); ?>
			<button type="submit" class="button-link button-link-delete" data-dx="confirm" data-confirm="<?php esc_attr_e( 'Rétablir tout le contenu par défaut ? Les modifications seront perdues.', 'dotalix' ); ?>"><?php esc_html_e( 'Rétablir le contenu par défaut', 'dotalix' ); ?></button>
		</form>
	</div>
	<?php
}

/**
 * Render a field (label + control).
 *
 * @param string $name  Input name.
 * @param string $id    Input id.
 * @param array  $field Field schema.
 * @param mixed  $value Current value.
 */
function dotalix_site_home_render_field( string $name, string $id, array $field, $value ): void {
	echo '<div class="dx-field dx-field--' . esc_attr( $field['type'] ) . '">';
	if ( 'repeater' === $field['type'] ) {
		echo '<span class="dx-field__label">' . esc_html( $field['label'] ) . '</span>';
	} else {
		echo '<label class="dx-field__label" for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label>';
	}
	dotalix_site_home_render_control( $name, $id, $field, $value );
	if ( ! empty( $field['help'] ) ) {
		echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
	}
	echo '</div>';
}

/**
 * Render an input control.
 *
 * @param string $name  Input name.
 * @param string $id    Input id.
 * @param array  $field Field schema.
 * @param mixed  $value Current value.
 */
function dotalix_site_home_render_control( string $name, string $id, array $field, $value ): void {
	switch ( $field['type'] ) {
		case 'textarea':
		case 'html':
		case 'lines':
			$rows = 'textarea' === $field['type'] ? 3 : 4;
			printf( '<textarea id="%1$s" name="%2$s" rows="%3$d" class="large-text">%4$s</textarea>', esc_attr( $id ), esc_attr( $name ), (int) $rows, esc_textarea( (string) $value ) );
			break;
		case 'select':
			printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
			foreach ( $field['options'] as $option => $label ) {
				printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $option ), selected( (string) $value, (string) $option, false ), esc_html( $label ) );
			}
			echo '</select>';
			break;
		case 'image':
			$default = (string) ( $field['default'] ?? '' );
			printf(
				'<div class="dx-image" data-default="%1$s" data-default-url="%2$s"><img class="dx-image__preview" src="%3$s" alt=""><input type="hidden" id="%4$s" name="%5$s" value="%6$s"><button type="button" class="button" data-dx="image">%7$s</button> <button type="button" class="button-link" data-dx="image-reset">%8$s</button></div>',
				esc_attr( $default ),
				esc_url( dotalix_home_image_url( $default ) ),
				esc_url( dotalix_home_image_url( $value, 'medium' ) ),
				esc_attr( $id ),
				esc_attr( $name ),
				esc_attr( (string) $value ),
				esc_html__( 'Choisir une image', 'dotalix' ),
				esc_html__( 'Image par défaut', 'dotalix' )
			);
			break;
		case 'repeater':
			$rows = is_array( $value ) ? array_values( $value ) : array();
			printf( '<div class="dx-repeater" data-next="%d"><div class="dx-rows">', count( $rows ) );
			foreach ( $rows as $index => $row ) {
				dotalix_site_home_render_row( $name, $id, $field, (string) $index, $row );
			}
			echo '</div><template>';
			dotalix_site_home_render_row( $name, $id, $field, '__i__', array() );
			printf( '</template><button type="button" class="button" data-dx="add">%s</button></div>', esc_html( $field['add_label'] ?? __( 'Ajouter un élément', 'dotalix' ) ) );
			break;
		default:
			printf( '<input type="text" id="%1$s" name="%2$s" value="%3$s" class="large-text">', esc_attr( $id ), esc_attr( $name ), esc_attr( (string) $value ) );
	}
}

/**
 * Render one repeater row.
 *
 * @param string $name  Repeater input name.
 * @param string $id    Repeater id.
 * @param array  $field Repeater schema.
 * @param string $index Row index or "__i__" for the template.
 * @param array  $row   Row values.
 */
function dotalix_site_home_render_row( string $name, string $id, array $field, string $index, array $row ): void {
	$title = '';
	foreach ( $field['fields'] as $sub_key => $sub_field ) {
		if ( in_array( $sub_field['type'], array( 'text', 'html' ), true ) && ! empty( $row[ $sub_key ] ) ) {
			$title = wp_strip_all_tags( (string) $row[ $sub_key ] );
			break;
		}
	}
	echo '<div class="dx-row"><div class="dx-row__bar">';
	printf( '<strong class="dx-row__title">%s</strong>', esc_html( '' !== $title ? $title : __( 'Nouvel élément', 'dotalix' ) ) );
	printf(
		'<button type="button" class="button-link" data-dx="up" aria-label="%1$s">↑</button><button type="button" class="button-link" data-dx="down" aria-label="%2$s">↓</button><button type="button" class="button-link button-link-delete" data-dx="remove">%3$s</button>',
		esc_attr__( 'Monter', 'dotalix' ),
		esc_attr__( 'Descendre', 'dotalix' ),
		esc_html__( 'Supprimer', 'dotalix' )
	);
	echo '</div><div class="dx-row__fields">';
	foreach ( $field['fields'] as $sub_key => $sub_field ) {
		$value = $row[ $sub_key ] ?? ( $sub_field['default'] ?? '' );
		dotalix_site_home_render_field( "{$name}[$index][$sub_key]", "$id-$index-$sub_key", $sub_field, $value );
	}
	echo '</div></div>';
}
