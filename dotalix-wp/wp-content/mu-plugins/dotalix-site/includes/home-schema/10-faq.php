<?php
/**
 * Home schema: FAQ heading (questions are in the FAQ menu).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'          => 'faq',
	'title'       => __( '10. FAQ — en-tête', 'dotalix' ),
	'description' => __( 'Les questions et réponses se gèrent dans le menu FAQ.', 'dotalix' ),
	'fields'      => array(
		'eyebrow' => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'FAQ',
		),
		'title'   => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Questions fréquentes',
		),
	),
);
