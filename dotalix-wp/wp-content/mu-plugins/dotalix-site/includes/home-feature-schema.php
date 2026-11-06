<?php
/**
 * Shared schema builder for the "features by role" blocks.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the schema of one role feature block.
 *
 * @param string $id       Section id.
 * @param string $title    Admin panel title.
 * @param array  $defaults Default values keyed by field.
 */
function dotalix_site_home_feature_schema( string $id, string $title, array $defaults ): array {
	$fields = array(
		'role'        => array(
			'type'  => 'text',
			'label' => __( 'Profil (sur-titre)', 'dotalix' ),
		),
		'color'       => array(
			'type'    => 'select',
			'label'   => __( 'Couleur du profil', 'dotalix' ),
			'options' => array(
				'teal'  => 'Turquoise',
				'amber' => 'Ambre',
				'blue'  => 'Bleu',
				'night' => 'Nuit',
			),
		),
		'title'       => array(
			'type'  => 'text',
			'label' => __( 'Titre', 'dotalix' ),
		),
		'text'        => array(
			'type'  => 'textarea',
			'label' => __( 'Texte', 'dotalix' ),
		),
		'items'       => array(
			'type'  => 'lines',
			'label' => __( 'Points clés (un par ligne)', 'dotalix' ),
		),
		'cta_label'   => array(
			'type'  => 'text',
			'label' => __( 'Bouton — libellé', 'dotalix' ),
		),
		'cta_url'     => array(
			'type'    => 'url',
			'label'   => __( 'Bouton — lien', 'dotalix' ),
			'default' => '#demo',
		),
		'tabs_label'  => array(
			'type'  => 'text',
			'label' => __( 'Nom accessible des onglets d’écrans', 'dotalix' ),
		),
		'screens'     => array(
			'type'      => 'repeater',
			'label'     => __( 'Écrans (onglets)', 'dotalix' ),
			'add_label' => __( 'Ajouter un écran', 'dotalix' ),
			'fields'    => array(
				'tab'     => array(
					'type'  => 'text',
					'label' => __( 'Libellé de l’onglet', 'dotalix' ),
				),
				'image'   => array(
					'type'  => 'image',
					'label' => __( 'Capture d’écran', 'dotalix' ),
				),
				'alt'     => array(
					'type'  => 'text',
					'label' => __( 'Texte alternatif', 'dotalix' ),
				),
				'bar'     => array(
					'type'  => 'text',
					'label' => __( 'Texte de la barre du navigateur', 'dotalix' ),
				),
				'caption' => array(
					'type'  => 'textarea',
					'label' => __( 'Légende', 'dotalix' ),
				),
			),
		),
		'extra'       => array(
			'type'    => 'select',
			'label'   => __( 'Élément flottant', 'dotalix' ),
			'options' => array(
				'none'    => __( 'Aucun', 'dotalix' ),
				'subcard' => __( 'Vignette image', 'dotalix' ),
				'badge'   => __( 'Badge texte', 'dotalix' ),
			),
			'default' => 'none',
		),
		'extra_side'  => array(
			'type'    => 'select',
			'label'   => __( 'Position de la vignette', 'dotalix' ),
			'options' => array(
				'right' => __( 'Droite', 'dotalix' ),
				'left'  => __( 'Gauche', 'dotalix' ),
			),
			'default' => 'right',
		),
		'extra_image' => array(
			'type'  => 'image',
			'label' => __( 'Vignette — image', 'dotalix' ),
		),
		'extra_title' => array(
			'type'  => 'text',
			'label' => __( 'Vignette — légende / badge — titre', 'dotalix' ),
		),
		'extra_text'  => array(
			'type'  => 'text',
			'label' => __( 'Badge — texte', 'dotalix' ),
		),
	);

	foreach ( $defaults as $key => $value ) {
		if ( isset( $fields[ $key ] ) ) {
			$fields[ $key ]['default'] = $value;
		}
	}

	return array(
		'id'     => $id,
		'title'  => $title,
		'fields' => $fields,
	);
}
