<?php
/**
 * Home schema: administrator feature block.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/home-feature-schema.php';

return dotalix_site_home_feature_schema(
	'feature_admin',
	__( '4d. Fonctionnalités — Administrateur', 'dotalix' ),
	array(
		'role'        => 'Administrateur & Direction SIH',
		'color'       => 'night',
		'title'       => 'Une gouvernance centralisée et un journal des actions horodaté',
		'text'        => 'Gérez les comptes du personnel, le référentiel des services hospitaliers (bâtiments, étages, médecins responsables), les créneaux de livraison et le journal des actions horodaté.',
		'items'       => "Annuaire des utilisateurs, affectation des rôles et invitations\nRéférentiel des 8 services hospitaliers & créneaux horaires\nJournal des actions (100+ événements) consultable et exportable en CSV",
		'cta_label'   => 'Découvrir l’espace Administration',
		'tabs_label'  => 'Écrans de l’espace Administrateur',
		'screens'     => array(
			array(
				'tab'     => '01 · Utilisateurs',
				'image'   => 'images/feature-admin.webp',
				'alt'     => 'Administration des utilisateurs : comptes, rôles et affectations par service',
				'bar'     => 'Dotalix — administration des utilisateurs et rôles',
				'caption' => 'Gestion des accès : 10 comptes collaborateurs répartis sur 5 rôles avec activation/désactivation immédiate.',
			),
			array(
				'tab'     => '02 · Services Hospitaliers',
				'image'   => 'images/feature-admin-services.webp',
				'alt'     => 'Référentiel des services hospitaliers : localisation, responsables et effectifs',
				'bar'     => 'Dotalix — référentiel des services hospitaliers',
				'caption' => 'Référentiel hospitalier : 8 services configurés avec localisation (Bâtiment/Étage), responsable médical et effectifs.',
			),
			array(
				'tab'     => '03 · Journal d’Audit',
				'image'   => 'images/feature-admin-audit.webp',
				'alt'     => 'Journal des actions : événements horodatés, recherche et export CSV',
				'bar'     => 'Dotalix — journal des actions horodaté',
				'caption' => 'Journal des actions : recherche instantanée par acteur ou commande, filtre par entité et export CSV.',
			),
		),
		'extra'       => 'subcard',
		'extra_side'  => 'left',
		'extra_image' => 'images/feature-admin-audit.webp',
		'extra_title' => 'Journal des actions horodaté',
	)
);
