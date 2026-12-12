<?php
/**
 * Home schema: testimonials heading (entries are in the Témoignages menu).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'          => 'temoignages',
	'title'       => __( '8. Témoignages — en-tête', 'dotalix' ),
	'description' => __( 'Section actuellement masquée sur le site. Les témoignages eux-mêmes se gèrent dans le menu Témoignages.', 'dotalix' ),
	'fields'      => array(
		'eyebrow'       => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Témoignages',
		),
		'title'         => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Les retours du terrain comptent',
		),
		'pending_label' => array(
			'type'    => 'text',
			'label'   => __( 'Mention des témoignages en attente', 'dotalix' ),
			'default' => 'Témoignage en cours de collecte',
		),
		'lead'          => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Nous recueillons actuellement les retours des équipes qui utilisent la plateforme. Les témoignages ci-dessous seront publiés après validation par leurs auteurs.',
		),
	),
);
