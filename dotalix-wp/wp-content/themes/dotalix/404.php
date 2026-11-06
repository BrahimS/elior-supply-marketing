<?php
/**
 * 404 template.
 *
 * @package Dotalix
 */

get_header();
?>
<div class="container legal">
	<h1><?php esc_html_e( 'Page introuvable', 'dotalix' ); ?></h1>
	<p><?php esc_html_e( 'La page demandée n’existe pas ou a été déplacée.', 'dotalix' ); ?></p>
	<p><a class="btn btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Retour à l’accueil', 'dotalix' ); ?></a></p>
</div>
<?php
get_footer();
