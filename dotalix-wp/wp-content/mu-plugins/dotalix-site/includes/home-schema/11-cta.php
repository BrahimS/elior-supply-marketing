<?php
/**
 * Home schema: final call to action.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'cta',
	'title'  => __( '11. Appel à l’action final', 'dotalix' ),
	'fields' => array(
		'title'           => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Découvrez ce que Dotalix peut apporter à votre organisation',
		),
		'text'            => array(
			'type'    => 'textarea',
			'label'   => __( 'Texte', 'dotalix' ),
			'default' => 'Échangeons sur vos besoins et explorons les possibilités de la plateforme pour vos équipes.',
		),
		'primary_label'   => array(
			'type'    => 'text',
			'label'   => __( 'Bouton principal — libellé', 'dotalix' ),
			'default' => 'Demander une démonstration',
		),
		'primary_url'     => array(
			'type'    => 'url',
			'label'   => __( 'Bouton principal — lien', 'dotalix' ),
			'default' => '#demo',
		),
		'secondary_label' => array(
			'type'    => 'text',
			'label'   => __( 'Bouton secondaire — libellé', 'dotalix' ),
			'default' => 'Nous contacter',
		),
		'secondary_url'   => array(
			'type'    => 'url',
			'label'   => __( 'Bouton secondaire — lien', 'dotalix' ),
			'help'    => __( 'Vide : e-mail de contact (Réglages → Dotalix).', 'dotalix' ),
			'default' => '',
		),
	),
);
