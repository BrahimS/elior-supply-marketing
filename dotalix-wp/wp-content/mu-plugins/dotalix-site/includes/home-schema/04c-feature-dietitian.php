<?php
/**
 * Home schema: dietitian feature block.
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

require_once dirname( __DIR__ ) . '/home-feature-schema.php';

return dotalix_site_home_feature_schema(
	'feature_dietitian',
	__( '4c. Fonctionnalités — Diététicienne', 'dotalix' ),
	array(
		'role'        => 'Diététicienne & Contrôle de gestion',
		'color'       => 'blue',
		'title'       => 'De la consommation par service à l’export comptable Excel en un clic',
		'text'        => 'Analysez chaque semaine les dotations livrées (Alimentaire, Non-Alimentaire, Alcool) par unité de soins, isolez les commandes hors facturation avec leur motif et exportez un classeur Excel multi-onglets prêt pour la comptabilité.',
		'items'       => "Graphiques comparatifs par service & répartition par catégorie\nZoom granulaire par unité hospitalière (ex. Cardiologie · 220,30 €)\nExport Excel (.xlsx) immédiat & envoi hebdomadaire automatisé",
		'cta_label'   => 'Découvrir l’espace Diététique',
		'tabs_label'  => 'Écrans de l’espace Diététicienne',
		'screens'     => array(
			array(
				'tab'     => '01 · Vue Hebdomadaire (789,10 €)',
				'image'   => 'images/feature-dietitian.webp',
				'alt'     => 'Rapports hebdomadaires diététique : montants à facturer et répartition par catégorie',
				'bar'     => 'Dotalix — rapports hebdomadaires & facturation',
				'caption' => 'Synthèse hebdomadaire : 11 commandes livrées, 5 services actifs, 789,10 € TTC à facturer et export Excel en 1 clic.',
			),
			array(
				'tab'     => '02 · Détail par Service (Cardiologie)',
				'image'   => 'images/feature-dietitian-ward.webp',
				'alt'     => 'Détail par service : dotations livrées en Cardiologie et ventilation quotidienne',
				'bar'     => 'Dotalix — détail granulaire service cardiologie',
				'caption' => 'Contrôle de gestion par service : détail de chaque commande livrée en Cardiologie (220,30 € TTC) et ventilation quotidienne.',
			),
		),
		'extra'       => 'badge',
		'extra_title' => 'Refacturation TTC',
		'extra_text'  => '51% Alimentaire · 49% Non-Alim.',
	)
);
