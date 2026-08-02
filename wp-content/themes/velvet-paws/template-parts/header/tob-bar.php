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

	<div class="container">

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