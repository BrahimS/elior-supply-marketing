<?php
/**
 * Home schema: interactive demonstration (animated preview + video).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Bundled defaults file.
$dotalix_scenes = json_decode( (string) file_get_contents( dirname( __DIR__ ) . '/home-data/demonstration-scenes.json' ), true );

$dotalix_chapter = static function ( $badge, $color, $time, $title, $desc, $label, $start, $end, $scene ) {
	return array(
		'badge' => $badge,
		'color' => $color,
		'time'  => $time,
		'title' => $title,
		'desc'  => $desc,
		'label' => $label,
		'start' => $start,
		'end'   => $end,
		'scene' => $scene,
	);
};

return array(
	'id'     => 'demonstration',
	'title'  => __( '6. Démonstration (aperçu animé et vidéo)', 'dotalix' ),
	'fields' => array(
		'eyebrow'            => array(
			'type'    => 'text',
			'label'   => __( 'Sur-titre', 'dotalix' ),
			'default' => 'Démonstration interactive',
		),
		'title'              => array(
			'type'    => 'text',
			'label'   => __( 'Titre', 'dotalix' ),
			'default' => 'Découvrez Dotalix en action',
		),
		'lead'               => array(
			'type'    => 'textarea',
			'label'   => __( 'Introduction', 'dotalix' ),
			'default' => 'Un aperçu animé construit à partir des captures réelles de l’application — données fictives de démonstration — ou la captation vidéo complète de 1 min 38.',
		),
		'tab_narrative'      => array(
			'type'    => 'text',
			'label'   => __( 'Onglet « aperçu animé »', 'dotalix' ),
			'default' => 'Aperçu animé (captures réelles)',
		),
		'tab_video'          => array(
			'type'    => 'text',
			'label'   => __( 'Onglet « vidéo »', 'dotalix' ),
			'default' => 'Vidéo complète (1 min 38 · MP4)',
		),
		'topbar_meta'        => array(
			'type'    => 'text',
			'label'   => __( 'Mention en haut du lecteur', 'dotalix' ),
			'default' => 'Aperçu animé · Captures réelles (démo)',
		),
		'scenes'             => array(
			'type'      => 'repeater',
			'label'     => __( 'Écrans de l’aperçu animé', 'dotalix' ),
			'add_label' => __( 'Ajouter un écran', 'dotalix' ),
			'fields'    => array(
				'step'    => array(
					'type'  => 'text',
					'label' => __( 'Numéro (ex. 01 / 12)', 'dotalix' ),
				),
				'short'   => array(
					'type'  => 'text',
					'label' => __( 'Libellé court (pastille)', 'dotalix' ),
				),
				'tag'     => array(
					'type'  => 'text',
					'label' => __( 'Étiquette', 'dotalix' ),
				),
				'text'    => array(
					'type'  => 'textarea',
					'label' => __( 'Légende', 'dotalix' ),
				),
				'image'   => array(
					'type'  => 'image',
					'label' => __( 'Capture d’écran', 'dotalix' ),
				),
				'alt'     => array(
					'type'  => 'text',
					'label' => __( 'Texte alternatif', 'dotalix' ),
				),
				'bar'     => array(
					'type'  => 'text',
					'label' => __( 'Texte de la barre du navigateur', 'dotalix' ),
				),
				'chapter' => array(
					'type'  => 'text',
					'label' => __( 'Chapitre associé (0 = premier)', 'dotalix' ),
				),
				'scroll'  => array(
					'type'  => 'text',
					'label' => __( 'Défilement de la capture (0 à 1)', 'dotalix' ),
				),
				'dwell'   => array(
					'type'  => 'text',
					'label' => __( 'Durée d’affichage (ms)', 'dotalix' ),
				),
			),
			'default'   => is_array( $dotalix_scenes ) ? $dotalix_scenes : array(),
		),
		'poster'             => array(
			'type'    => 'image',
			'label'   => __( 'Image d’attente de la vidéo', 'dotalix' ),
			'default' => 'images/video-poster.webp',
		),
		'video_url'          => array(
			'type'    => 'url',
			'label'   => __( 'Fichier vidéo MP4', 'dotalix' ),
			'help'    => __( 'URL d’un MP4 de la médiathèque. Vide : vidéo fournie avec le thème (avec sous-titres).', 'dotalix' ),
			'default' => '',
		),
		'overlay_title'      => array(
			'type'    => 'text',
			'label'   => __( 'Bouton de lecture — titre', 'dotalix' ),
			'default' => 'Lancer la démonstration',
		),
		'overlay_text'       => array(
			'type'    => 'text',
			'label'   => __( 'Bouton de lecture — sous-titre', 'dotalix' ),
			'default' => 'Captation réelle de la plateforme · 1 min 38',
		),
		'overlay_aria'       => array(
			'type'    => 'text',
			'label'   => __( 'Bouton de lecture — nom accessible', 'dotalix' ),
			'default' => 'Lancer la vidéo de démonstration complète (1 minute 38)',
		),
		'chapters'           => array(
			'type'      => 'repeater',
			'label'     => __( 'Chapitres', 'dotalix' ),
			'add_label' => __( 'Ajouter un chapitre', 'dotalix' ),
			'fields'    => array(
				'title' => array(
					'type'  => 'text',
					'label' => __( 'Titre', 'dotalix' ),
				),
				'badge' => array(
					'type'  => 'text',
					'label' => __( 'Badge', 'dotalix' ),
				),
				'color' => array(
					'type'    => 'select',
					'label'   => __( 'Couleur du badge', 'dotalix' ),
					'options' => array(
						'teal'   => 'Turquoise',
						'amber'  => 'Ambre',
						'blue'   => 'Bleu',
						'purple' => 'Violet',
					),
					'default' => 'teal',
				),
				'time'  => array(
					'type'  => 'text',
					'label' => __( 'Repère (ex. Écrans 01–05)', 'dotalix' ),
				),
				'desc'  => array(
					'type'  => 'text',
					'label' => __( 'Description', 'dotalix' ),
				),
				'label' => array(
					'type'  => 'text',
					'label' => __( 'Libellé complet (annonce)', 'dotalix' ),
				),
				'start' => array(
					'type'  => 'text',
					'label' => __( 'Début dans la vidéo (secondes)', 'dotalix' ),
				),
				'end'   => array(
					'type'  => 'text',
					'label' => __( 'Fin dans la vidéo (secondes)', 'dotalix' ),
				),
				'scene' => array(
					'type'  => 'text',
					'label' => __( 'Écran de l’aperçu animé (0 = premier)', 'dotalix' ),
				),
			),
			'default'   => array(
				$dotalix_chapter( '01 · Infirmière', 'teal', 'Écrans 01–05', 'Commande & suivi', 'Dashboard, catalogue, panier, créneau et bon PDF', 'Profil Infirmière — Catalogue, panier et suivi', '3.5', '34.8', '1' ),
				$dotalix_chapter( '02 · Cuisine', 'amber', 'Écrans 06–09', 'Traitement & Tarifs', 'File prioritaire, ajustement, checklist et marges TTC', 'Profil Responsable Cuisine — File de commandes et préparation', '34.8', '62.4', '5' ),
				$dotalix_chapter( '03 · Diététicienne', 'blue', 'Écrans 10–11', 'Suivi & Facturation', 'Rapports hebdomadaires (789,10 €) et zoom par service', 'Profil Diététicienne — Rapports hebdomadaires et analyses', '62.4', '78.3', '9' ),
				$dotalix_chapter( '04 · Administrateur', 'purple', 'Écran 12', 'Administration & audit', 'Utilisateurs, 8 services hospitaliers et journal des actions', 'Profil Administrateur — Utilisateurs, services et audit', '78.3', '98.5', '11' ),
			),
		),
		'transcript_summary' => array(
			'type'    => 'text',
			'label'   => __( 'Transcription — libellé', 'dotalix' ),
			'default' => 'Lire la transcription complète de la vidéo',
		),
		'transcript'         => array(
			'type'    => 'html',
			'label'   => __( 'Transcription (HTML simple autorisé)', 'dotalix' ),
			'default' => "<p>La vidéo présente les parcours réels de la plateforme, profil par profil, capturés dans l’application en production.</p>\n<p><strong>Infirmière (00:03)</strong> — Le tableau de bord affiche les commandes récentes et les statistiques du mois. Depuis le catalogue, l’utilisatrice recherche un produit, filtre par catégorie et ajoute des articles au panier. Elle finalise la commande en renseignant le service de destination, la date et le créneau de livraison, puis suit ses commandes et leur statut de traitement.</p>\n<p><strong>Responsable Cuisine (00:35)</strong> — La file de commandes liste les demandes avec leur statut, des filtres et une actualisation automatique. Le responsable ouvre l’ajustement d’une commande, consulte la file de préparation (checklist par commande), gère le catalogue (prix d’achat, de vente, marges) et consulte les rapports d’activité.</p>\n<p><strong>Diététicienne (01:02)</strong> — Les rapports hebdomadaires présentent les commandes traitées, les montants à facturer et les répartitions par catégorie, avec le détail par service.</p>\n<p><strong>Administrateur (01:18)</strong> — L’interface d’administration permet de gérer les utilisateurs et leurs rôles, de configurer les services de l’établissement et de consulter le journal d’audit, où chaque action est tracée et exportable.</p>",
		),
		'cta_label'          => array(
			'type'    => 'text',
			'label'   => __( 'Bouton — libellé', 'dotalix' ),
			'default' => 'Planifier une démo personnalisée',
		),
		'cta_url'            => array(
			'type'    => 'url',
			'label'   => __( 'Bouton — lien', 'dotalix' ),
			'default' => '#demo',
		),
	),
);
