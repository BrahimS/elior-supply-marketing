<?php
/**
 * Front page (landing Dotalix).
 *
 * @package Dotalix
 */

get_header();

get_template_part( 'template-parts/front/hero' );
get_template_part( 'template-parts/front/benefits' );
get_template_part( 'template-parts/front/solution' );
get_template_part( 'template-parts/front/fonctionnalites' );
get_template_part( 'template-parts/front/impact' );
get_template_part( 'template-parts/front/demonstration' );
get_template_part( 'template-parts/front/fonctionnement' );
get_template_part( 'template-parts/front/temoignages' );
get_template_part( 'template-parts/front/securite' );
get_template_part( 'template-parts/front/faq' );
get_template_part( 'template-parts/front/cta' );
get_template_part( 'template-parts/front/demo' );

get_footer();
