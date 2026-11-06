<?php
/**
 * Generic page (legal pages, etc.).
 *
 * @package Dotalix
 */

get_header();
?>
<div class="container legal">
	<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '← Retour à l’accueil', 'dotalix' ); ?></a></p>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<h1><?php the_title(); ?></h1>
		<?php the_content(); ?>
	<?php endwhile; ?>
</div>
<?php
get_footer();
