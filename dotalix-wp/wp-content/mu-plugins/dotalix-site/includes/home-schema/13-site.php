<?php
/**
 * Home schema: header and footer texts (menus are edited in Apparence → Menus).
 *
 * @package DotalixSite
 */

defined( 'ABSPATH' ) || exit;

$dotalix_fields = array(
	'skip_link'          => array( __( 'Lien d’évitement (accessibilité)', 'dotalix' ), 'Aller au contenu principal' ),
	'login_label'        => array( __( 'En-tête — lien de connexion', 'dotalix' ), 'Se connecter' ),
	'header_cta_label'   => array( __( 'En-tête — bouton', 'dotalix' ), 'Demander une démo' ),
	'footer_tagline'     => array( __( 'Pied de page — accroche', 'dotalix' ), 'La plateforme de gestion des commandes de dotation pour les établissements de santé.' ),
	'heading_explore'    => array( __( 'Pied de page — titre colonne menu', 'dotalix' ), 'Explorer' ),
	'heading_product'    => array( __( 'Pied de page — titre colonne produit', 'dotalix' ), 'Produit' ),
	'product_app_label'  => array( __( 'Pied de page — lien application', 'dotalix' ), 'Accéder à l’application' ),
	'product_demo_label' => array( __( 'Pied de page — lien démonstration', 'dotalix' ), 'Demander une démonstration' ),
	'heading_contact'    => array( __( 'Pied de page — titre colonne contact', 'dotalix' ), 'Contact' ),
	'heading_legal'      => array( __( 'Pied de page — titre colonne légal', 'dotalix' ), 'Légal' ),
	'notfound_title'     => array( __( 'Page 404 — titre', 'dotalix' ), 'Page introuvable' ),
	'notfound_text'      => array( __( 'Page 404 — texte', 'dotalix' ), 'La page demandée n’existe pas ou a été déplacée.' ),
	'notfound_button'    => array( __( 'Page 404 — bouton', 'dotalix' ), 'Retour à l’accueil' ),
	'copyright'          => array( __( 'Pied de page — mention après « © année »', 'dotalix' ), 'Dotalix — Tous droits réservés.' ),
	'lightbox_close'     => array( __( 'Visionneuse d’images — bouton fermer', 'dotalix' ), 'Fermer' ),
	'video_unsupported'  => array( __( 'Vidéo — message si navigateur incompatible', 'dotalix' ), 'Votre navigateur ne prend pas en charge la lecture vidéo HTML5.' ),
);

$dotalix_schema = array();
foreach ( $dotalix_fields as $dotalix_key => $dotalix_field ) {
	$dotalix_schema[ $dotalix_key ] = array(
		'type'    => 'text',
		'label'   => $dotalix_field[0],
		'default' => $dotalix_field[1],
	);
}
$dotalix_schema['seo_title']       = array(
	'type'    => 'text',
	'label'   => __( 'SEO — titre de la page d’accueil', 'dotalix' ),
	'default' => 'Dotalix — Gestion des commandes de dotation hospitalière',
);
$dotalix_schema['seo_description'] = array(
	'type'    => 'textarea',
	'label'   => __( 'SEO — méta-description de la page d’accueil', 'dotalix' ),
	'default' => 'Dotalix centralise les commandes de dotation hospitalière : catalogue, suivi, préparation et rapports pour les équipes soignantes, cuisine et diététique.',
);
$dotalix_schema['og_image_alt']    = array(
	'type'    => 'text',
	'label'   => __( 'SEO — texte alternatif de l’image de partage', 'dotalix' ),
	'default' => 'Aperçu de la plateforme Dotalix pour les équipes hospitalières',
);

$dotalix_schema['app_url']        = array(
	'type'    => 'url',
	'label'   => __( 'URL de l’application (liens « Se connecter »)', 'dotalix' ),
	'default' => 'https://commande-ambulatoire-dotataion-production-8bd0.up.railway.app/',
);
$dotalix_schema['header_cta_url'] = array(
	'type'    => 'url',
	'label'   => __( 'En-tête — lien du bouton', 'dotalix' ),
	'default' => '#demo',
);

$dotalix_schema['og_image'] = array(
	'type'    => 'image',
	'label'   => __( 'Image de partage (réseaux sociaux, 1200 × 630)', 'dotalix' ),
	'default' => 'images/og-cover.png',
);

return array(
	'id'          => 'site',
	'title'       => __( '13. En-tête & pied de page', 'dotalix' ),
	'description' => __( 'Les menus se modifient dans Apparence → Menus, l’e-mail de contact dans Réglages → Dotalix. Les liens légaux reprennent le titre des pages.', 'dotalix' ),
	'fields'      => $dotalix_schema,
);
