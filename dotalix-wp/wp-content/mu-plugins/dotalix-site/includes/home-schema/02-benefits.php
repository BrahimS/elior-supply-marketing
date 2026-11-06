<?php
/**
 * Home schema: benefits.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'benefits',
	'title'  => __( '2. Piliers de la plateforme', 'dotalix' ),
	'fields' => array(
		'eyebrow' => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Piliers de la plateforme',
		),
		'title'   => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Conçue pour fluidifier chaque étape',
		),
		'lead'    => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Une architecture claire qui relie les services de soins, la cuisine et l’administration autour des mêmes données opérationnelles.',
		),
		'cards'   => array(
			'type'      => 'repeater',
			'label'     => __( 'Cartes', 'dotalix' ),
			'add_label' => __( 'Ajouter une carte', 'dotalix' ),
			'fields'    => array(
				'title'      => array(
					'type'  => 'text',
					'label' => __( 'Titre', 'dotalix' ),
				),
				'text'       => array(
					'type'  => 'textarea',
					'label' => __( 'Texte', 'dotalix' ),
				),
				'link_label' => array(
					'type'    => 'text',
					'label'   => __( 'Libellé du lien', 'dotalix' ),
					'default' => 'Explorer ↗',
				),
				'link_url'   => array(
					'type'  => 'url',
					'label' => __( 'Lien', 'dotalix' ),
				),
				'style'      => array(
					'type'    => 'select',
					'label'   => __( 'Illustration', 'dotalix' ),
					'options' => array(
						'teal'   => __( 'Commandes (turquoise)', 'dotalix' ),
						'amber'  => __( 'Suivi (ambre)', 'dotalix' ),
						'blue'   => __( 'Équipes (bleu)', 'dotalix' ),
						'purple' => __( 'Rapports (violet)', 'dotalix' ),
					),
					'default' => 'teal',
				),
			),
			'default'   => array(
				array(
					'title'      => 'Centralisation des commandes',
					'text'       => 'Toutes les demandes de dotation regroupées dans un même espace de travail.',
					'link_label' => 'Explorer ↗',
					'link_url'   => '#fonctionnalites',
					'style'      => 'teal',
				),
				array(
					'title'      => 'Suivi opérationnel',
					'text'       => 'Chaque commande est suivie pas à pas, de la préparation à la livraison.',
					'link_label' => 'Explorer ↗',
					'link_url'   => '#fonctionnement',
					'style'      => 'amber',
				),
				array(
					'title'      => 'Coordination entre les équipes',
					'text'       => 'Soins, cuisine et diététique travaillent sur les mêmes informations.',
					'link_label' => 'Explorer ↗',
					'link_url'   => '#solution',
					'style'      => 'blue',
				),
				array(
					'title'      => 'Accès aux rapports',
					'text'       => 'Rapports et analyses disponibles pour piloter l’activité.',
					'link_label' => 'Explorer ↗',
					'link_url'   => '#demonstration',
					'style'      => 'purple',
				),
			),
		),
	),
);
