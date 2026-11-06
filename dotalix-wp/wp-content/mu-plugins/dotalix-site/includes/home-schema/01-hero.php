<?php
/**
 * Home schema: hero.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'hero',
	'title'  => __( '1. Hero (haut de page)', 'dotalix' ),
	'fields' => array(
		'title'               => array(
			'type'    => 'text',
			'label'   => __( 'Titre (ligne 1)', 'dotalix' ),
			'default' => 'Vos dotations hospitalières,',
		),
		'title_accent'        => array(
			'type'    => 'text',
			'label'   => __( 'Titre (ligne 2, couleur accent)', 'dotalix' ),
			'default' => 'de la commande à la facturation.',
		),
		'lead'                => array(
			'type'    => 'textarea',
			'label'   => __( 'Texte d’introduction', 'dotalix' ),
			'default' => 'Reliez les équipes soignantes, la cuisine centrale et la diététique dans un même outil : commandes, préparation, suivi et exports de facturation.',
		),
		'cta_primary_label'   => array(
			'type'    => 'text',
			'label'   => __( 'Bouton principal — libellé', 'dotalix' ),
			'default' => 'Demander une démonstration',
		),
		'cta_primary_url'     => array(
			'type'    => 'url',
			'label'   => __( 'Bouton principal — lien', 'dotalix' ),
			'help'    => __( 'URL ou ancre de section (#demo, #faq…).', 'dotalix' ),
			'default' => '#demo',
		),
		'cta_secondary_label' => array(
			'type'    => 'text',
			'label'   => __( 'Bouton secondaire — libellé', 'dotalix' ),
			'default' => 'Explorer les écrans réels',
		),
		'cta_secondary_url'   => array(
			'type'    => 'url',
			'label'   => __( 'Bouton secondaire — lien', 'dotalix' ),
			'default' => '#demonstration',
		),
		'widget_top_title'    => array(
			'type'    => 'text',
			'label'   => __( 'Vignette haut — titre', 'dotalix' ),
			'default' => 'Bonjour, Marie ! · Cardiologie',
		),
		'widget_top_sub'      => array(
			'type'    => 'text',
			'label'   => __( 'Vignette haut — sous-titre', 'dotalix' ),
			'default' => '9 commandes · 224 articles · 4 créneaux/j',
		),
		'widget_top_pills'    => array(
			'type'    => 'lines',
			'label'   => __( 'Vignette haut — étiquettes (une par ligne)', 'dotalix' ),
			'default' => "Soins\nCuisine\nDiététique\nAdmin",
		),
		'widget_left_badge'   => array(
			'type'    => 'text',
			'label'   => __( 'Vignette gauche — badge', 'dotalix' ),
			'default' => 'Activité hebdomadaire',
		),
		'widget_left_title'   => array(
			'type'    => 'text',
			'label'   => __( 'Vignette gauche — titre', 'dotalix' ),
			'default' => '789,10 € TTC à facturer',
		),
		'widget_left_sub'     => array(
			'type'    => 'text',
			'label'   => __( 'Vignette gauche — sous-titre', 'dotalix' ),
			'default' => '5 services actifs · 29 commandes suivies',
		),
		'widget_right_title'  => array(
			'type'    => 'text',
			'label'   => __( 'Vignette droite — titre', 'dotalix' ),
			'default' => 'File cuisine temps réel',
		),
		'widget_right_sub'    => array(
			'type'    => 'text',
			'label'   => __( 'Vignette droite — sous-titre', 'dotalix' ),
			'default' => '7 nouvelles · 2 en prép. · Actualisation 10s',
		),
		'ribbon_label'        => array(
			'type'    => 'text',
			'label'   => __( 'Sélecteur de profils — consigne', 'dotalix' ),
			'default' => 'Cliquez sur un profil pour prévisualiser son interface réelle',
		),
		'screens'             => array(
			'type'      => 'repeater',
			'label'     => __( 'Captures d’écran par profil (la première est affichée par défaut)', 'dotalix' ),
			'add_label' => __( 'Ajouter un profil', 'dotalix' ),
			'fields'    => array(
				'label' => array(
					'type'  => 'text',
					'label' => __( 'Nom du profil', 'dotalix' ),
				),
				'image' => array(
					'type'  => 'image',
					'label' => __( 'Capture d’écran', 'dotalix' ),
				),
				'alt'   => array(
					'type'  => 'text',
					'label' => __( 'Texte alternatif de la capture', 'dotalix' ),
				),
				'bar'   => array(
					'type'  => 'text',
					'label' => __( 'Texte de la barre du navigateur', 'dotalix' ),
				),
				'color' => array(
					'type'    => 'select',
					'label'   => __( 'Couleur de la pastille', 'dotalix' ),
					'options' => array(
						'teal'  => 'Turquoise',
						'gold'  => 'Or',
						'blue'  => 'Bleu',
						'night' => 'Nuit',
					),
					'default' => 'teal',
				),
			),
			'default'   => array(
				array(
					'label' => 'Équipes soignantes',
					'image' => 'images/hero-dashboard.webp',
					'alt'   => 'Tableau de bord Dotalix : commandes récentes, actions rapides et statistiques du mois',
					'bar'   => 'Dotalix — tableau de bord infirmière (cardiologie)',
					'color' => 'teal',
				),
				array(
					'label' => 'Responsables Cuisine',
					'image' => 'images/feature-kitchen.webp',
					'alt'   => 'File de commandes Responsable Cuisine : tri prioritaire, urgences et actions',
					'bar'   => 'Dotalix — file de commandes en cuisine centrale',
					'color' => 'gold',
				),
				array(
					'label' => 'Suivi Diététique',
					'image' => 'images/feature-dietitian.webp',
					'alt'   => 'Rapports hebdomadaires Diététicienne : 789,10 € à facturer sur 5 services actifs',
					'bar'   => 'Dotalix — rapports hebdomadaires & facturation diététique',
					'color' => 'blue',
				),
				array(
					'label' => 'Administration & Audit',
					'image' => 'images/feature-admin-audit.webp',
					'alt'   => 'Journal des actions Administrateur : événements horodatés et export CSV',
					'bar'   => 'Dotalix — gouvernance & journal des actions',
					'color' => 'night',
				),
			),
		),
		'data_note'           => array(
			'type'    => 'text',
			'label'   => __( 'Mention sous les profils', 'dotalix' ),
			'default' => 'Captures de l’application — données fictives de démonstration.',
		),
	),
);
