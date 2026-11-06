<?php
/**
 * Home schema: nurse feature block.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/home-feature-schema.php';

return dotalix_site_home_feature_schema(
	'feature_nurse',
	__( '4a. Fonctionnalités — Infirmière', 'dotalix' ),
	array(
		'role'        => 'Infirmière & Cadres de soins',
		'color'       => 'teal',
		'title'       => 'Commander et renouveler la dotation du service en toute simplicité',
		'text'        => 'Un parcours inspiré du e-commerce et pensé pour le rythme des unités de soins : parcourir le catalogue illustré, choisir un créneau horaire valide, soumettre la demande et télécharger le bon PDF avec QR code.',
		'items'       => "Catalogue visuel de 20+ références avec stock en direct\nPlanification par créneau (08h–10h à 16h–18h) & niveau d’urgence\nSuivi horodaté pas à pas et relance en 1 clic",
		'cta_label'   => 'Découvrir l’espace Soins',
		'tabs_label'  => 'Écrans de l’espace Infirmière',
		'screens'     => array(
			array(
				'tab'     => '01 · Catalogue',
				'image'   => 'images/feature-nurse.webp',
				'alt'     => 'Catalogue produits Dotalix : recherche, filtres par famille et ajout au panier',
				'bar'     => 'Dotalix — catalogue produits illustré',
				'caption' => 'Catalogue dotation : filtres par famille (Alimentaire, Boissons, Médical) et ajout rapide au panier.',
			),
			array(
				'tab'     => '02 · Dashboard',
				'image'   => 'images/hero-dashboard.webp',
				'alt'     => 'Tableau de bord infirmière : commandes du service Cardiologie, statistiques et actions rapides',
				'bar'     => 'Dotalix — tableau de bord cardiologie',
				'caption' => 'Tableau de bord infirmier : 9 commandes passées, 224 articles et renouvellement en 1 clic.',
			),
			array(
				'tab'     => '03 · Créneaux & Priorité',
				'image'   => 'images/feature-nurse-checkout.webp',
				'alt'     => 'Validation de commande : service de destination, créneaux horaires et niveau de priorité',
				'bar'     => 'Dotalix — planification & créneaux de livraison',
				'caption' => 'Validation de commande : sélection du service, contrôle des créneaux horaires et priorité (Standard, Urgent, Urgence).',
			),
			array(
				'tab'     => '04 · Suivi & PDF',
				'image'   => 'images/feature-nurse-timeline.webp',
				'alt'     => 'Suivi de commande : timeline horodatée, ajustement cuisine et bon de livraison PDF',
				'bar'     => 'Dotalix — suivi commande & bon PDF / QR',
				'caption' => 'Traçabilité de bout en bout : timeline horodatée, bandeau d’ajustement cuisine et bon de livraison PDF.',
			),
		),
		'extra'       => 'subcard',
		'extra_side'  => 'right',
		'extra_image' => 'images/feature-nurse-orders.webp',
		'extra_title' => 'Historique & suivi en temps réel',
	)
);
