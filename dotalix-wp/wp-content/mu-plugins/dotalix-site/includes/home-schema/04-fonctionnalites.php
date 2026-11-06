<?php
/**
 * Home schema: features section heading (role blocks are in 04a–04d).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'fonctionnalites',
	'title'  => __( '4. Fonctionnalités — en-tête', 'dotalix' ),
	'fields' => array(
		'eyebrow'        => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Fonctionnalités',
		),
		'title'          => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Une expérience adaptée à chaque métier',
		),
		'lead'           => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Dotalix propose un espace de travail dédié à chaque profil de l’établissement, avec les fonctionnalités qui correspondent à son rôle.',
		),
		'caption_prefix' => array(
			'type'    => 'text',
			'label'   => __( 'Préfixe des légendes', 'dotalix' ),
			'default' => 'Capture réelle :',
		),
		'zoom_label'     => array(
			'type'    => 'text',
			'label'   => __( 'Bouton d’agrandissement', 'dotalix' ),
			'default' => 'Agrandir',
		),
	),
);
