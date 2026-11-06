<?php
/**
 * 404 template.
 *
 * @package Dotalix
 */

get_header();
?>
<div class="container legal">
	<h1><?php echo esc_html( dotalix_home( 'site.notfound_title' ) ); ?></h1>
	<p><?php echo esc_html( dotalix_home( 'site.notfound_text' ) ); ?></p>
	<p><a class="btn btn--accent" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( dotalix_home( 'site.notfound_button' ) ); ?></a></p>
</div>
<?php
get_footer();
