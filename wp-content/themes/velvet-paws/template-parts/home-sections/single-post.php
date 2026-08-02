<?php
/**
 * Blog Section
 *
 * @package Velvet_Paws
 */

$enabled = get_theme_mod( 'velvet_paws_blog_enable', true );

if ( ! $enabled ) {
    return;
}

$badge      = get_theme_mod( 'velvet_paws_blog_badge' );
$title      = get_theme_mod( 'velvet_paws_blog_title' );
$desc       = get_theme_mod( 'velvet_paws_blog_desc' );
$button     = get_theme_mod( 'velvet_paws_blog_button_text' );
$button_url = get_theme_mod( 'velvet_paws_blog_button_link', home_url( '/blog/' ) );
$post_count = get_theme_mod( 'velvet_paws_blog_posts', 3 );

$query = new WP_Query(
    array(
        'post_type'           => 'post',
        'posts_per_page'      => absint( $post_count ),
        'ignore_sticky_posts' => true,
    )
);

if ( $query->have_posts() ) :
?>

<section class="velvet-paws-blog py-5">

    <div class="container">

        <div class="section-title text-center mb-5">

            <?php if ( $badge ) : ?>
                <span class="blog-badge">
                    <span class="dashicons dashicons-edit-page"></span>
                    <?php echo esc_html( $badge ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $title ) : ?>
                <h2><?php echo esc_html( $title ); ?></h2>
            <?php endif; ?>

            <?php if ( $desc ) : ?>
                <p><?php echo wp_kses_post( $desc ); ?></p>
            <?php endif; ?>

        </div>

        <div class="row g-4">

            <?php
            $count = 0;

            while ( $query->have_posts() ) :
                $query->the_post();

                if ( 0 === $count ) :
                ?>

                    <div class="col-lg-7">

                        <article class="featured-blog-card">

                            <a href="<?php the_permalink(); ?>">

                                <?php if ( has_post_thumbnail() ) : ?>

                                    <div class="blog-image">

                                        <?php the_post_thumbnail( 'large', array( 'class' => 'img-fluid w-100' ) ); ?>

                                    </div>

                                <?php endif; ?>

                            </a>

                            <div class="blog-content">

                                <div class="blog-meta">

                                    <span class="category">

                                        <?php the_category( ', ' ); ?>

                                    </span>

                                    <span class="date">

                                        <span class="dashicons dashicons-calendar-alt"></span>

                                        <?php echo esc_html( get_the_date() ); ?>

                                    </span>

                                </div>

                                <h3>

                                    <a href="<?php the_permalink(); ?>">

                                        <?php the_title(); ?>

                                    </a>

                                </h3>

                                <p>

                                    <?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?>

                                </p>

                                <a class="read-more" href="<?php the_permalink(); ?>">

                                    <?php esc_html_e( 'Read More', 'velvet-paws' ); ?>

                                    <span class="dashicons dashicons-arrow-right-alt2"></span>

                                </a>

                            </div>

                        </article>

                    </div>

                    <div class="col-lg-5">

                        <div class="row g-4">

                <?php
                else :
                ?>

                            <div class="col-12">

                                <article class="small-blog-card">

                                    <div class="row g-0 align-items-center">

                                        <div class="col-md-5">

                                            <a href="<?php the_permalink(); ?>">

                                                <?php
                                                if ( has_post_thumbnail() ) {
                                                    the_post_thumbnail(
                                                        'medium',
                                                        array(
                                                            'class' => 'img-fluid w-100',
                                                        )
                                                    );
                                                }
                                                ?>

                                            </a>

                                        </div>

                                        <div class="col-md-7">

                                            <div class="small-content">

                                                <div class="small-meta">

                                                    <?php the_category( ', ' ); ?>

                                                </div>

                                                <h5>

                                                    <a href="<?php the_permalink(); ?>">

                                                        <?php the_title(); ?>

                                                    </a>

                                                </h5>

                                                <span class="small-date">

                                                    <span class="dashicons dashicons-calendar-alt"></span>

                                                    <?php echo esc_html( get_the_date() ); ?>

                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                </article>

                            </div>

                <?php
                endif;

                $count++;

            endwhile;
            ?>

                        </div>

                    </div>

        </div>

        <?php if ( $button ) : ?>

            <div class="text-center mt-5">

                <a href="<?php echo esc_url( $button_url ); ?>" class="blog-btn">

                    <?php echo esc_html( $button ); ?>

                </a>

            </div>

        <?php endif; ?>

    </div>

</section>

<?php
endif;

wp_reset_postdata();
?>