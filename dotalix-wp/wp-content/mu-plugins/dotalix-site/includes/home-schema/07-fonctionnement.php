<?php
/**
 * Home schema: how it works (steps).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'fonctionnement',
	'title'  => __( '7. Comment ça marche (étapes)', 'dotalix' ),
	'fields' => array(
		'eyebrow' => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Comment ça marche',
		),
		'title'   => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Trois étapes, un parcours clair',
		),
		'lead'    => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'De la saisie de la dotation par le service de soins jusqu’au suivi des livraisons et des rapports d’activité.',
		),
		'steps'   => array(
			'type'      => 'repeater',
			'label'     => __( 'Étapes', 'dotalix' ),
			'add_label' => __( 'Ajouter une étape', 'dotalix' ),
			'fields'    => array(
				'title' => array(
					'type'  => 'text',
					'label' => __( 'Titre', 'dotalix' ),
				),
				'text'  => array(
					'type'  => 'textarea',
					'label' => __( 'Texte', 'dotalix' ),
				),
				'icon'  => array(
					'type'    => 'select',
					'label'   => __( 'Icône', 'dotalix' ),
					'options' => array(
						'teal'  => __( 'Panier (turquoise)', 'dotalix' ),
						'amber' => __( 'Colonnes (ambre)', 'dotalix' ),
						'blue'  => __( 'Graphique (bleu)', 'dotalix' ),
					),
					'default' => 'teal',
				),
			),
			'default'   => array(
				array(
					'title' => '1. Commander',
					'text'  => 'L’utilisateur habilité prépare sa commande dans le catalogue et la soumet.',
					'icon'  => 'teal',
				),
				array(
					'title' => '2. Traiter',
					'text'  => 'Les équipes concernées consultent et traitent les commandes selon le processus configuré.',
					'icon'  => 'amber',
				),
				array(
					'title' => '3. Suivre',
					'text'  => 'Les utilisateurs suivent les commandes et consultent les rapports disponibles.',
					'icon'  => 'blue',
				),
			),
		),
	),
);
