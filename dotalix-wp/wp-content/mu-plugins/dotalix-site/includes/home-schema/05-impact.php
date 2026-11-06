<?php
/**
 * Home schema: impact banner (KPIs).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

return array(
	'id'     => 'impact',
	'title'  => __( '5. Impact opérationnel (bandeau chiffres)', 'dotalix' ),
	'fields' => array(
		'eyebrow' => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Impact opérationnel',
		),
		'title'   => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Gagnez un temps précieux en réunissant soins, cuisine et diététique',
		),
		'text'    => array(
			'type'    => 'textarea',
			'label'   => __( 'Texte', 'dotalix' ),
			'default' => 'Une base transactionnelle unique où chaque commande, chaque ajustement et chaque prix unitaire TTC est synchronisé sans ressaisie.',
		),
		'kpis'    => array(
			'type'      => 'repeater',
			'label'     => __( 'Indicateurs', 'dotalix' ),
			'add_label' => __( 'Ajouter un indicateur', 'dotalix' ),
			'fields'    => array(
				'value' => array(
					'type'  => 'text',
					'label' => __( 'Valeur', 'dotalix' ),
				),
				'label' => array(
					'type'  => 'text',
					'label' => __( 'Libellé', 'dotalix' ),
				),
			),
			'default'   => array(
				array(
					'value' => '1 clic',
					'label' => 'Renouvellement d’une dotation récurrente',
				),
				array(
					'value' => '10 s',
					'label' => 'Rafraîchissement automatique de la file cuisine',
				),
				array(
					'value' => 'TTC',
					'label' => 'Prix figés à la commande & actions horodatées',
				),
				array(
					'value' => '8',
					'label' => 'Services hospitaliers configurés',
				),
			),
		),
		'note'    => array(
			'type'    => 'text',
			'label'   => __( 'Mention', 'dotalix' ),
			'default' => 'Chiffres et captures issus d’un jeu de données de démonstration.',
		),
	),
);
