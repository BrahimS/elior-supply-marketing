<?php
/**
 * Home schema: trust & security.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

$dotalix_colors = array(
	'teal'   => 'Turquoise',
	'amber'  => 'Ambre',
	'purple' => 'Violet',
	'blue'   => 'Bleu',
	'green'  => 'Vert',
);

return array(
	'id'     => 'securite',
	'title'  => __( '9. Confiance & sécurité', 'dotalix' ),
	'fields' => array(
		'eyebrow'    => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Confiance & sécurité',
		),
		'title'      => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Une solution pensée pour les environnements exigeants',
		),
		'lead'       => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Chaque action critique — création de commande, changement de statut, ajustement de stock ou modification tarifaire — est consignée dans un journal des actions horodaté, consultable et exportable en CSV.',
		),
		'image'      => array(
			'type'    => 'image',
			'label'   => __( 'Image d’aperçu', 'dotalix' ),
			'default' => 'images/feature-admin-audit.webp',
		),
		'image_alt'  => array(
			'type'    => 'text',
			'label'   => __( 'Texte alternatif de l’image', 'dotalix' ),
			'default' => 'Aperçu du journal des actions horodaté Dotalix',
		),
		'image_pill' => array(
			'type'    => 'text',
			'label'   => __( 'Étiquette sur l’image', 'dotalix' ),
			'default' => 'Journal des actions horodaté',
		),
		'cta_label'  => array(
			'type'    => 'text',
			'label'   => __( 'Bouton — libellé', 'dotalix' ),
			'default' => 'Échanger avec l’équipe',
		),
		'cta_url'    => array(
			'type'    => 'url',
			'label'   => __( 'Bouton — lien', 'dotalix' ),
			'default' => '#demo',
		),
		'cards'      => array(
			'type'      => 'repeater',
			'label'     => __( 'Cartes', 'dotalix' ),
			'add_label' => __( 'Ajouter une carte', 'dotalix' ),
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
						'securite-2' => __( 'Accès', 'dotalix' ),
						'securite-3' => __( 'Rôles', 'dotalix' ),
						'securite-4' => __( 'Audit', 'dotalix' ),
						'securite-5' => __( 'Hébergement', 'dotalix' ),
						'securite-6' => __( 'Sécurité', 'dotalix' ),
						'securite-7' => __( 'Confidentialité', 'dotalix' ),
					),
					'default' => 'securite-2',
				),
				'color' => array(
					'type'    => 'select',
					'label'   => __( 'Couleur', 'dotalix' ),
					'options' => $dotalix_colors,
					'default' => 'teal',
				),
			),
			'default'   => array(
				array(
					'title' => 'Gestion des accès',
					'text'  => 'Chaque utilisateur se connecte avec ses identifiants, dans un espace adapté à son profil.',
					'icon'  => 'securite-2',
					'color' => 'teal',
				),
				array(
					'title' => 'Rôles utilisateurs',
					'text'  => 'Quatre profils distincts — administrateur, infirmière, responsable cuisine, diététicienne — avec des espaces dédiés.',
					'icon'  => 'securite-3',
					'color' => 'amber',
				),
				array(
					'title' => 'Fonctions d’audit',
					'text'  => 'L’administrateur dispose de fonctions d’audit pour suivre l’activité de la plateforme.',
					'icon'  => 'securite-4',
					'color' => 'purple',
				),
				array(
					'title' => 'Hébergement',
					'text'  => 'Application web hébergée dans le cloud, accessible depuis un navigateur sans installation locale.',
					'icon'  => 'securite-5',
					'color' => 'blue',
				),
				array(
					'title' => 'Pratiques de sécurité',
					'text'  => 'Connexion par e-mail et mot de passe, réinitialisation sécurisée et échanges servis en HTTPS.',
					'icon'  => 'securite-6',
					'color' => 'green',
				),
				array(
					'title' => 'Confidentialité',
					'text'  => 'Les données sont associées à des comptes et à des rôles. La politique de confidentialité détaillera les traitements avant publication.',
					'icon'  => 'securite-7',
					'color' => 'teal',
				),
			),
		),
	),
);
