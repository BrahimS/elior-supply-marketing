<?php
/**
 * Home schema: solution (before / after).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'solution',
	'title'  => __( '3. La solution (avant / après)', 'dotalix' ),
	'fields' => array(
		'eyebrow'      => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'La solution',
		),
		'title'        => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Une organisation plus fluide, au même endroit',
		),
		'lead'         => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Dans beaucoup d’établissements, les commandes de dotation reposent sur des échanges dispersés. Dotalix regroupe les demandes, le suivi et la coordination dans une plateforme unique.',
		),
		'before_badge' => array(
			'type'    => 'text',
			'label'   => __( 'Colonne « avant » — badge', 'dotalix' ),
			'default' => 'Sans outil dédié',
		),
		'before_title' => array(
			'type'    => 'text',
			'label'   => __( 'Colonne « avant » — titre', 'dotalix' ),
			'default' => 'Aujourd’hui',
		),
		'before_items' => array(
			'type'    => 'lines',
			'label'   => __( 'Colonne « avant » — points (un par ligne)', 'dotalix' ),
			'default' => "Informations dispersées entre formulaires, tableurs et échanges informels\nMultiplication des appels et messages pour une même commande\nSuivi des commandes complexe, sans statut visible pour tous\nVisibilité limitée sur l’activité et les opérations",
		),
		'after_badge'  => array(
			'type'    => 'text',
			'label'   => __( 'Colonne « après » — badge', 'dotalix' ),
			'default' => 'Plateforme unifiée',
		),
		'after_title'  => array(
			'type'    => 'text',
			'label'   => __( 'Colonne « après » — titre', 'dotalix' ),
			'default' => 'Avec Dotalix',
		),
		'after_items'  => array(
			'type'    => 'lines',
			'label'   => __( 'Colonne « après » — points (un par ligne)', 'dotalix' ),
			'default' => "Les demandes sont passées et centralisées dans le catalogue produits\nChaque profil consulte les commandes qui le concernent, au même endroit\nLe traitement suit des étapes visibles — de la réception à la livraison\nDes rapports et analyses donnent de la visibilité aux équipes",
		),
	),
);
