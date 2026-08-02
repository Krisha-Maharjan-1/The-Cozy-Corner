<?php
/**
 * Template Name: Home Page Template
 */
?>

<?php get_header(); ?>


<main id="content">
    

    <div id="content" class="page-container container-fluid">
        <?php do_action( 'velvet_paws_before_section1' ); ?>

        <?php get_template_part( 'template-parts/home-sections/hero' ); ?>

        <?php get_template_part( 'template-parts/home-sections/about' ); ?>

        <?php do_action( 'velvet_paws_before_section1' ); ?>

        <?php get_template_part( 'template-parts/home-sections/single-post' ); ?>


                <?php do_action( 'velvet_paws_before_section1' ); ?>

                <?php get_template_part( 'template-parts/home-sections/heartfelt-moments' ); ?>


            



    </div>

</main>

<?php get_footer(); ?>
