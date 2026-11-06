<?php
/**
 * Home schema: kitchen feature block.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/home-feature-schema.php';

return dotalix_site_home_feature_schema(
	'feature_kitchen',
	__( '4b. Fonctionnalités — Responsable Cuisine', 'dotalix' ),
	array(
		'role'        => 'Responsable Cuisine & Préparateur',
		'color'       => 'amber',
		'title'       => 'Une tour de contrôle temps réel pour absorber les pics d’activité',
		'text'        => 'File de commandes triée automatiquement par niveau d’urgence et créneau de livraison, pointage numérique ligne à ligne sur tablette, ajustement côte à côte sans altérer la demande initiale et gestion des marges TTC.',
		'items'       => "File prioritaire actualisée toutes les 10s + commandes manuelles\nAjustement côte à côte & exemption de facturation motivée\nChecklist préparation numérique & tarification planifiée",
		'cta_label'   => 'Découvrir l’espace Cuisine',
		'tabs_label'  => 'Écrans de l’espace Cuisine',
		'screens'     => array(
			array(
				'tab'     => '01 · File Prioritaire',
				'image'   => 'images/feature-kitchen.webp',
				'alt'     => 'File de commandes cuisine : filtres, badges d’urgence et actions',
				'bar'     => 'Dotalix — file de commandes en cuisine centrale',
				'caption' => 'File prioritaire temps réel : 7 nouvelles commandes, 2 en préparation, badges URGENCE / URGENT et actions groupées.',
			),
			array(
				'tab'     => '02 · Ajustement',
				'image'   => 'images/feature-kitchen-adjust.webp',
				'alt'     => 'Ajustement de commande : demande initiale conservée et quantités ajustées',
				'bar'     => 'Dotalix — ajustement côte à côte & facturation',
				'caption' => 'Ajustement sans altération : commande originale conservée à gauche, quantités ajustées à droite et option Hors facturation.',
			),
			array(
				'tab'     => '03 · Checklist',
				'image'   => 'images/feature-kitchen-checklist.webp',
				'alt'     => 'Checklist de préparation numérique : pointage article par article',
				'bar'     => 'Dotalix — checklist numérique préparateur',
				'caption' => 'Checklist zéro papier : pointage article par article avec remarques de lot et validation de remise au service.',
			),
			array(
				'tab'     => '04 · Marges & Prix',
				'image'   => 'images/feature-kitchen-pricing.webp',
				'alt'     => 'Gestion tarifaire : prix TTC, marges et revalorisation planifiée',
				'bar'     => 'Dotalix — gestion produits, marges & tarifs planifiés',
				'caption' => 'Gestion tarifaire TTC : calcul automatique des marges (17%) et revalorisation planifiée (4,90 € dès le 31/10/2026).',
			),
		),
		'extra'       => 'badge',
		'extra_title' => 'Étapes & Priorités',
		'extra_text'  => 'Urgence · En préparation · Livré',
	)
);
