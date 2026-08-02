<?php
/**
 * Hero Section
 *
 * @package Velvet_Paws
 */

$enabled = get_theme_mod( 'velvet_paws_hero_enable', true );

if ( ! $enabled ) {
    return;
}

$badge      = get_theme_mod( 'velvet_paws_hero_badge' );
$title      = get_theme_mod( 'velvet_paws_hero_title' );
$desc       = get_theme_mod( 'velvet_paws_hero_desc' );
$btn_text   = get_theme_mod( 'velvet_paws_hero_btn_text' );
$btn_link   = get_theme_mod( 'velvet_paws_hero_btn_link' );
$btn2_text  = get_theme_mod( 'velvet_paws_hero_btn2_text' );
$btn2_link  = get_theme_mod( 'velvet_paws_hero_btn2_link' );
$image      = get_theme_mod(
    'velvet_paws_hero_image',
    get_template_directory_uri() . '/assets/images/hero.png'
);

$stats = get_theme_mod( 'velvet_paws_hero_stats_number', 3 );
?>

<section class="velvet-paws-hero">

    <div class="container">

        <div class="row align-items-center">

            <!-- LEFT -->
            <div class="col-lg-6">

                <div class="hero-content">

                    <?php if ( $badge ) : ?>

                        <span class="hero-badge">

                            <i class="fas fa-paw"></i>

                            <?php echo esc_html( $badge ); ?>

                        </span>

                    <?php endif; ?>

                    <?php if ( $title ) : ?>

                        <h1>

                            <?php echo esc_html( $title ); ?>

                        </h1>

                    <?php endif; ?>

                    <?php if ( $desc ) : ?>

                        <p>

                            <?php echo wp_kses_post( $desc ); ?>

                        </p>

                    <?php endif; ?>

                    <div class="hero-buttons">

                        <?php if ( $btn_text ) : ?>

                            <a href="<?php echo esc_url( $btn_link ); ?>" class="btn hero-btn">

                                <?php echo esc_html( $btn_text ); ?>

                            </a>

                        <?php endif; ?>

                        <?php if ( $btn2_text ) : ?>

                            <a href="<?php echo esc_url( $btn2_link ); ?>" class="btn hero-btn-outline">

                                <?php echo esc_html( $btn2_text ); ?>

                            </a>

                        <?php endif; ?>

                    </div>

                    <?php if ( $stats ) : ?>

                        <div class="hero-stats row">

                            <?php for ( $i = 1; $i <= $stats; $i++ ) : ?>

                                <div class="col-4">

                                    <div class="hero-stat">

                                        <strong>

                                            <?php echo esc_html( get_theme_mod( 'velvet_paws_hero_stat_value' . $i ) ); ?>

                                        </strong>

                                        <span>

                                            <?php echo esc_html( get_theme_mod( 'velvet_paws_hero_stat_label' . $i ) ); ?>

                                        </span>

                                    </div>

                                </div>

                            <?php endfor; ?>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-6">

                <div class="hero-image">

                    <img
                        src="<?php echo esc_url( $image ); ?>"
                        alt="<?php esc_attr_e( 'Hero', 'velvet-paws' ); ?>"
                        class="img-fluid"
                    >

                </div>

            </div>

        </div>

    </div>

</section>