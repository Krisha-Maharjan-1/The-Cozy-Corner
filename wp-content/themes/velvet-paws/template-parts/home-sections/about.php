<?php
/**
 * About Section
 *
 * @package Velvet_Paws
 */

$enabled = get_theme_mod( 'velvet_paws_about_enable', true );

if ( ! $enabled ) {
	return;
}

$badge    = get_theme_mod( 'velvet_paws_about_badge' );
$title    = get_theme_mod( 'velvet_paws_about_title' );
$desc     = get_theme_mod( 'velvet_paws_about_desc' );
$image    = get_theme_mod( 'velvet_paws_about_image', get_template_directory_uri() . '/assets/images/about.jpg' );
$image2   = get_theme_mod( 'velvet_paws_about_image2', get_template_directory_uri() . '/assets/images/about-small.jpg' );
$btn_text = get_theme_mod( 'velvet_paws_about_btn_text' );
$btn_link = get_theme_mod( 'velvet_paws_about_btn_link' );

?>

<section class="velvet-paws-about py-5">

	<div class="container">

		<div class="row align-items-center g-5">

			<!-- Images -->

			<div class="col-lg-6">

				<div class="about-images">

					<div class="about-main-image">
						<img src="<?php echo esc_url( $image ); ?>" alt="<?php esc_attr_e( 'About Image', 'velvet-paws' ); ?>" class="img-fluid">
					</div>

					<div class="about-small-image">
						<img src="<?php echo esc_url( $image2 ); ?>" alt="<?php esc_attr_e( 'Cat', 'velvet-paws' ); ?>" class="img-fluid">
					</div>

					<div class="experience-card">

						<span class="number">5K+</span>

						<span class="text">
							<?php esc_html_e( 'Happy Cat Parents', 'velvet-paws' ); ?>
						</span>

					</div>

					<div class="paw paw-1">🐾</div>
					<div class="paw paw-2">🐾</div>

				</div>

			</div>

			<!-- Content -->

			<div class="col-lg-6">

				<div class="about-content">

					<?php if ( $badge ) : ?>

						<span class="section-badge">

							<span class="dashicons dashicons-heart"></span>

							<?php echo esc_html( $badge ); ?>

						</span>

					<?php endif; ?>

					<?php if ( $title ) : ?>

						<h2><?php echo esc_html( $title ); ?></h2>

					<?php endif; ?>

					<?php if ( $desc ) : ?>

						<p class="about-desc">

							<?php echo wp_kses_post( $desc ); ?>

						</p>

					<?php endif; ?>

					<div class="about-features">

						<?php
						for ( $i = 1; $i <= 3; $i++ ) :

							$feature = get_theme_mod( 'velvet_paws_about_feature' . $i );

							if ( empty( $feature ) ) {
								continue;
							}
							?>

							<div class="feature-box">

								<div class="feature-icon">

									<span class="dashicons dashicons-yes-alt"></span>

								</div>

								<div class="feature-text">

									<?php echo esc_html( $feature ); ?>

								</div>

							</div>

						<?php endfor; ?>

					</div>

					<?php if ( $btn_text ) : ?>

						<a href="<?php echo esc_url( $btn_link ); ?>" class="btn about-btn">

							<?php echo esc_html( $btn_text ); ?>

						</a>

					<?php endif; ?>

				</div>

			</div>

		</div>

	</div>

</section>