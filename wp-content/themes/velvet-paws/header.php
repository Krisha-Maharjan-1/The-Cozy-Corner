<?php
/**
 * The Header for our theme.
 *
 * @package velvet-paws
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

  <?php do_action( 'wp_body_open' ); ?>
  
  <a class="skip-link screen-reader-text" href="#content"><?php echo esc_html__('Skip to content', 'velvet-paws'); ?></a>

<?php

$enabled = get_theme_mod( 'velvet_paws_topbar_enable', true );

if ( ! $enabled ) {
    return;
}

$text      = get_theme_mod( 'velvet_paws_topbar_text' );
$hours     = get_theme_mod( 'velvet_paws_topbar_hours' );
$btn_text  = get_theme_mod( 'velvet_paws_topbar_btn_text' );
$btn_link  = get_theme_mod( 'velvet_paws_topbar_btn_link' );

$facebook  = get_theme_mod( 'velvet_paws_topbar_facebook' );
$instagram = get_theme_mod( 'velvet_paws_topbar_instagram' );
$twitter   = get_theme_mod( 'velvet_paws_topbar_twitter' );
?>

<div class="velvet-topbar">

    <div class="container-fluid">

        <div class="row align-items-center">

            <div class="col-lg-4 col-md-12 text-center text-lg-start">

                <div class="topbar-left">

                    <span class="dashicons dashicons-heart"></span>

                    <?php echo esc_html( $text ); ?>

                </div>

            </div>

            <div class="col-lg-4 d-none d-lg-block text-center">

                <div class="topbar-hours">

                    <span class="dashicons dashicons-clock"></span>

                    <?php echo esc_html( $hours ); ?>

                </div>

            </div>

            <div class="col-lg-4 text-center text-lg-end">

                <div class="topbar-right">

                    <div class="top-social">

                        <?php if ( $facebook ) : ?>

                            <a href="<?php echo esc_url( $facebook ); ?>">

                                <span class="dashicons dashicons-facebook-alt"></span>

                            </a>

                        <?php endif; ?>

                        <?php if ( $instagram ) : ?>

                            <a href="<?php echo esc_url( $instagram ); ?>">

                                📷

                            </a>

                        <?php endif; ?>

                        <?php if ( $twitter ) : ?>

                            <a href="<?php echo esc_url( $twitter ); ?>">

                                𝕏

                            </a>

                        <?php endif; ?>

                    </div>

                    <?php if ( $btn_text ) : ?>

                        <a class="topbar-btn" href="<?php echo esc_url( $btn_link ); ?>">

                            <?php echo esc_html( $btn_text ); ?>

                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

</div>


  
  <div class="container header-border">
    <div class="row">
      <div class="col-lg-3 col-6">
        <div class="site-branding">
          <?php if ( has_custom_logo() ) : ?>
            <div class="site-logo"><?php the_custom_logo(); ?></div>
          <?php else : ?>
            <h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
            <p class="site-description"><?php bloginfo( 'description' ); ?></p>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-9 col-6">
        <header id="Main-head-class" class="site-header">
          <?php do_action( 'velvet_paws_before_header' ); ?>
          <?php get_template_part('template-parts/header/header-file'); ?>
        </header>
      </div>
    </div>
  </div>

  <!-- End of Header -->
