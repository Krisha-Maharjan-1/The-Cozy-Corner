<?php
/**
 * Template Name: Custom Home Page
 *
 * @package Home Interior Decor
 * @subpackage home_interior_decor
 */

get_header(); ?>

<main id="tp_content" role="main">
	<?php do_action( 'home_interior_decor_before_slider' ); ?>

	<?php get_template_part( 'template-parts/home/slider' ); ?>
	<?php do_action( 'home_interior_decor_after_slider' ); ?>

	<?php get_template_part( 'template-parts/home/product_cat' ); ?>
	<?php do_action( 'home_interior_decor_after_product_cat' ); ?>

	<?php get_template_part( 'template-parts/home/home-content' ); ?>
	<?php do_action( 'home_interior_decor_after_home_content' ); ?>
</main>

<?php get_footer();