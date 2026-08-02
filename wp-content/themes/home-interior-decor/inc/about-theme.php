<?php
/**
 * Home Interior Decor Theme Page
 *
 * @package Home Interior Decor
 */

function home_interior_decor_admin_scripts() {
	wp_dequeue_script('home-interior-decor-custom-scripts');
}
add_action( 'admin_enqueue_scripts', 'home_interior_decor_admin_scripts' );

if ( ! defined( 'HOME_INTERIOR_DECOR_FREE_THEME_URL' ) ) {
	define( 'HOME_INTERIOR_DECOR_FREE_THEME_URL', 'https://www.themespride.com/products/free-interior-wordpress-theme' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_PRO_THEME_URL' ) ) {
	define( 'HOME_INTERIOR_DECOR_PRO_THEME_URL', 'https://www.themespride.com/products/home-decor-wordpress-theme' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_DEMO_THEME_URL' ) ) {
	define( 'HOME_INTERIOR_DECOR_DEMO_THEME_URL', 'https://page.themespride.com/home-interior-decor-pro/' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_DOCS_THEME_URL' ) ) {
    define( 'HOME_INTERIOR_DECOR_DOCS_THEME_URL', 'https://page.themespride.com/demo/docs/home-interior-decor-lite/' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_RATE_THEME_URL' ) ) {
    define( 'HOME_INTERIOR_DECOR_RATE_THEME_URL', 'https://wordpress.org/support/theme/home-interior-decor/reviews/#new-post' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_CHANGELOG_THEME_URL' ) ) {
    define( 'HOME_INTERIOR_DECOR_CHANGELOG_THEME_URL', get_template_directory() . '/readme.txt' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_SUPPORT_THEME_URL' ) ) {
    define( 'HOME_INTERIOR_DECOR_SUPPORT_THEME_URL', 'https://wordpress.org/support/theme/home-interior-decor/' );
}
if ( ! defined( 'HOME_INTERIOR_DECOR_THEME_BUNDLE' ) ) {
    define( 'HOME_INTERIOR_DECOR_THEME_BUNDLE', 'https://www.themespride.com/products/wordpress-theme-bundle' );
}

/**
 * Add theme page
 */
function home_interior_decor_menu() {
	add_theme_page( esc_html__( 'About Theme', 'home-interior-decor' ), esc_html__( 'Begin Installation - Import Demo', 'home-interior-decor' ), 'edit_theme_options', 'home-interior-decor-about', 'home_interior_decor_about_display' );
}
add_action( 'admin_menu', 'home_interior_decor_menu' );

/**
 * Display About page
 */
function home_interior_decor_about_display() {
	$home_interior_decor_theme = wp_get_theme();
	?>
	<div class="wrap about-wrap full-width-layout">
		<!-- top-detail -->
		<?php
		// Only show if NOT dismissed
		if ( ! get_option('dismissed-get_started-detail', false ) ) { 
		?>
		    <!-- top-detail -->
		    <div class="detail-theme" id="detail-theme-box">
		        <button type="button" class="close-btn" id="close-detail-theme">
		            <?php esc_html_e( 'Dismiss', 'home-interior-decor' ); ?>
		        </button>
		        <h2><?php echo esc_html__( 'Hey, Thank you for Installing Home Interior Decor Theme!', 'home-interior-decor' ); ?></h2>

		        <a href="<?php echo esc_url( admin_url( 'themes.php?page=home-interior-decor-about' ) ); ?>">
		            <?php esc_html_e( 'Get Started', 'home-interior-decor' ); ?>
		        </a>
		        <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="site-editor" target="_blank">
		            <?php esc_html_e( 'Site Editor', 'home-interior-decor' ); ?>
		        </a>

		        <a href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme" target="_blank">
		            <?php esc_html_e( 'Upgrade to Pro', 'home-interior-decor' ); ?>
		        </a>

		        <a href="<?php echo esc_url( HOME_INTERIOR_DECOR_THEME_BUNDLE ); ?>" class="rate-theme" target="_blank">
		            <?php esc_html_e( 'Get Bundle', 'home-interior-decor' ); ?>
		        </a>
		    </div>
		<?php 
		} ?>
		
		<nav class="nav-tab-wrapper wp-clearfix home-interior-decor-tab-sec" aria-label="<?php esc_attr_e( 'Secondary menu', 'home-interior-decor' ); ?>">
		    <button class="nav-tab home-interior-decor-tablinks active"
		        onclick="home_interior_decor_open_tab(event, 'tp_demo_import')">
		        <?php esc_html_e( 'One Click Demo Import', 'home-interior-decor' ); ?>
		    </button>

		    <button class="nav-tab home-interior-decor-tablinks"
		        onclick="home_interior_decor_open_tab(event, 'tp_about_theme')">
		        <?php esc_html_e( 'About', 'home-interior-decor' ); ?>
		    </button>

		    <button class="nav-tab home-interior-decor-tablinks"
		        onclick="home_interior_decor_open_tab(event, 'tp_free_vs_pro')">
		        <?php esc_html_e( 'Compare Free Vs Pro', 'home-interior-decor' ); ?>
		    </button>

		    <button class="nav-tab home-interior-decor-tablinks"
		        onclick="home_interior_decor_open_tab(event, 'tp_changelog')">
		        <?php esc_html_e( 'Changelog', 'home-interior-decor' ); ?>
		    </button>

		    <button class="nav-tab home-interior-decor-tablinks blink wp-bundle"
		        onclick="home_interior_decor_open_tab(event, 'tp_get_bundle')">
		        <?php esc_html_e( 'Get WordPress Theme Bundle (130+ Themes)', 'home-interior-decor' ); ?>
		    </button>
		</nav>

		<?php
			home_interior_decor_demo_import();

			home_interior_decor_main_screen();

			home_interior_decor_changelog_screen();

			home_interior_decor_free_vs_pro();

			home_interior_decor_get_bundle();
		?>

		<p class="actions">
			<a target="_blank"href="<?php echo esc_url( HOME_INTERIOR_DECOR_FREE_THEME_URL ); ?>" class="theme-info-btn" target="_blank" target="_blank"><?php esc_html_e( 'Theme Info', 'home-interior-decor' ); ?></a>
			<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_DEMO_THEME_URL ); ?>" class="view-demo" target="_blank"><?php esc_html_e( 'View Demo', 'home-interior-decor' ); ?></a>
			<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_DOCS_THEME_URL ); ?>" class="instruction-theme" target="_blank"><?php esc_html_e( 'Theme Documentation', 'home-interior-decor' ); ?></a>
			<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme" target="_blank"><?php esc_html_e( 'Upgrade to pro', 'home-interior-decor' ); ?></a>
		</p>

		<h1><?php echo esc_html( $home_interior_decor_theme ); ?></h1>
		<div class="about-theme">
			<div class="theme-description">
				<p class="about-text content">
					<?php
					// Remove last sentence of description.
					$home_interior_decor_description = explode( '. ', $home_interior_decor_theme->get( 'Description' ) );
					array_pop( $home_interior_decor_description );

					$home_interior_decor_description = implode( '. ', $home_interior_decor_description );

					echo esc_html( $home_interior_decor_description . '.' );
				?></p>
				
			</div>
			<div class="theme-screenshot">
				<img src="<?php echo esc_url( $home_interior_decor_theme->get_screenshot() ); ?>" />
			</div>
		</div>
	<?php
}


/**
 * Output the Demo Import screen (JS tab based).
 */
function home_interior_decor_demo_import() {

	// Load whizzie demo importer
	$home_interior_decor_child_whizzie  = get_stylesheet_directory() . '/inc/whizzie.php';
	$home_interior_decor_parent_whizzie = get_template_directory() . '/inc/whizzie.php';

	if ( file_exists( $home_interior_decor_child_whizzie ) ) {
		require_once $home_interior_decor_child_whizzie;
	} elseif ( file_exists( $home_interior_decor_parent_whizzie ) ) {
		require_once $home_interior_decor_parent_whizzie;
	}

	/* ---------------------------------------------------------
	 * SAVE DEMO IMPORT STATUS
	 * --------------------------------------------------------- */
	if ( isset( $_GET['import-demo'] ) && $_GET['import-demo'] === 'true' ) {
		update_option( 'home_interior_decor_demo_imported', true );
		delete_option( 'home_interior_decor_demo_popup_shown' ); // allow popup once
	}

	/* ---------------------------------------------------------
	 * RESET DEMO (OPTIONAL)
	 * --------------------------------------------------------- */
	if ( isset( $_GET['reset-demo'] ) && $_GET['reset-demo'] === 'true' ) {
		delete_option( 'home_interior_decor_demo_imported' );
		delete_option( 'home_interior_decor_demo_popup_shown' );
		wp_safe_redirect( remove_query_arg( 'reset-demo' ) );
		exit;
	}

	$home_interior_decor_demo_imported  = get_option( 'home_interior_decor_demo_imported', false );
	$home_interior_decor_popup_shown    = get_option( 'home_interior_decor_demo_popup_shown', false );
	$home_interior_decor_show_popup_now = ( $home_interior_decor_demo_imported && ! $home_interior_decor_popup_shown );
	?>

	<div id="tp_demo_import" class="home-interior-decor-tabcontent">

	<?php if ( $home_interior_decor_demo_imported ) : ?>

		<!-- ================= SUCCESS STATE ================= -->
		<div class="content-row">
			<div class="col card success-demo text-center">
				<p class="imp-success">
					<?php esc_html_e( 'Demo Imported Successfully!', 'home-interior-decor' ); ?>
				</p><br>

				<div class="demo-button-three">
					<a class="button button-primary" href="<?php echo esc_url( home_url('/') ); ?>" target="_blank">
						<?php esc_html_e( 'View Site', 'home-interior-decor' ); ?>
					</a>

					<a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" target="_blank">
						<?php esc_html_e( 'Edit Site', 'home-interior-decor' ); ?>
					</a>

					<?php if ( defined( 'HOME_INTERIOR_DECOR_DOCS_THEME_URL' ) ) : ?>
						<a class="button button-primary" href="<?php echo esc_url( HOME_INTERIOR_DECOR_DOCS_THEME_URL ); ?>" target="_blank">
							<?php esc_html_e( 'Documentation', 'home-interior-decor' ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<div class="theme-price col card">
				<div class="price-flex">
					<div class="price-content">
						<h3><?php esc_html_e( 'Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></h3>
						<p class="main-flash"><?php 
						  printf(
						    /* translators: 1: bold FLASH DEAL text, 2: discount code */
						    esc_html__( '%1$s - Get 20%% Discount on All Themes, Use code %2$s', 'home-interior-decor' ),
						    '<strong class="bold-text">' . esc_html__( 'FLASH DEAL', 'home-interior-decor' ) . '</strong>',
						    '<strong class="bold-text">' . esc_html__( 'QBSALE20', 'home-interior-decor' ) . '</strong>'
						  ); 
						  ?></p>
						 <p>
						  <del><?php echo esc_html__( '$59', 'home-interior-decor' ); ?></del>
						  <strong class="bold-price"><?php echo esc_html__( '$39', 'home-interior-decor' ); ?></strong>
						</p>
					</div>
					<div class="price-img">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-img.png" alt="theme-img" />
					</div>
				</div>
				<div class="main-pro-price">
					<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme price-pro" target="_blank"><?php esc_html_e( 'Upgrade To Premium Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></a>
				</div>
			</div>
		</div>

	<?php else : ?>

		<!-- ================= INSTALL STATE ================= -->
		<div class="content-row">
			<div class="col card demo-btn text-center">
				<form id="demo-importer-form" method="post">
					<p class="demo-title"><?php esc_html_e( 'Demo Importer', 'home-interior-decor' ); ?></p>
					<p class="demo-des">
						<?php esc_html_e( 'Import demo content with one click. You can customize everything later.', 'home-interior-decor' ); ?>
					</p>

					<button type="submit" class="button button-primary">
						<?php esc_html_e( 'Begin Installation – Import Demo', 'home-interior-decor' ); ?>
					</button>

					<div id="page-loader" style="display:none;margin-top:15px;">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/loader.png' ); ?>" width="40">
						<p><?php esc_html_e( 'Importing demo, please wait...', 'home-interior-decor' ); ?></p>
					</div>
				</form>
			</div>
			<div class="theme-price col card">
				<div class="price-flex">
					<div class="price-content">
						<h3><?php esc_html_e( 'Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></h3>
						<p class="main-flash"><?php 
						  printf(
						    /* translators: 1: bold FLASH DEAL text, 2: discount code */
						    esc_html__( '%1$s - Get 20%% Discount on All Themes, Use code %2$s', 'home-interior-decor' ),
						    '<strong class="bold-text">' . esc_html__( 'FLASH DEAL', 'home-interior-decor' ) . '</strong>',
						    '<strong class="bold-text">' . esc_html__( 'QBSALE20', 'home-interior-decor' ) . '</strong>'
						  ); 
						  ?></p>
						 <p>
						  <del><?php echo esc_html__( '$59', 'home-interior-decor' ); ?></del>
						  <strong class="bold-price"><?php echo esc_html__( '$39', 'home-interior-decor' ); ?></strong>
						</p>
					</div>
					<div class="price-img">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-img.png" alt="theme-img" />
					</div>
				</div>
				<div class="main-pro-price">
					<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme price-pro" target="_blank"><?php esc_html_e( 'Upgrade To Premium Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></a>
				</div>
			</div>
		</div>

		<script>
		jQuery(function($){
			$('#demo-importer-form').on('submit', function(e){
				e.preventDefault();
				if(confirm('<?php esc_html_e( 'Are you sure you want to import demo content?', 'home-interior-decor' ); ?>')){
					$('#page-loader').show();
					let url = new URL(window.location.href);
					url.searchParams.set('import-demo','true');
					window.location.href = url;
				}
			});
		});
		</script>

	<?php endif; ?>

	</div>

	<?php if ( $home_interior_decor_show_popup_now ) : ?>
	<!-- ================= SUCCESS POPUP (ONLY ONCE) ================= -->
	<div id="demo-success-modal" class="modal-overlay">
		<div class="modal-content">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/demo-icon.png' ); ?>" alt="">
			<h2><?php esc_html_e( 'Demo Successfully Imported!', 'home-interior-decor' ); ?></h2>

			<div class="modal-buttons">
				<a class="button button-primary" href="<?php echo esc_url( home_url('/') ); ?>" target="_blank">
					<?php esc_html_e( 'View Site', 'home-interior-decor' ); ?>
				</a>
				<a class="button" href="<?php echo esc_url( admin_url( 'themes.php?page=home-interior-decor-about' ) ); ?>">
					<?php esc_html_e( 'Go To Dashboard', 'home-interior-decor' ); ?>
				</a>
			</div>
		</div>
	</div>

	<script>
		document.addEventListener("DOMContentLoaded", function () {
			const modal = document.getElementById("demo-success-modal");
			if (!modal) return;

			modal.style.display = "flex";

			// Mark popup as permanently shown (only once)
			fetch('<?php echo esc_url( admin_url( 'admin-ajax.php?action=home_interior_decor_popup_done' ) ); ?>');

			// Close popup on ANY button click
			modal.querySelectorAll('a.button').forEach(function(btn){
				btn.addEventListener('click', function(){
					modal.style.display = "none";
				});
			});
		});
	</script>

	<?php endif; ?>

	<?php
}


/**
 * Output the main about screen.
 */
function home_interior_decor_main_screen() {
	
	?>
	<div id="tp_about_theme" class="home-interior-decor-tabcontent">
		<div class="content-row">
			<div class="feature-section two-col">
				<div class="col card">
					<h2 class="title"><?php esc_html_e( 'Theme Customizer', 'home-interior-decor' ); ?></h2>
					<p><?php esc_html_e( 'All Theme Options are available via Customize screen.', 'home-interior-decor' ) ?></p>
					<p><a target="_blank" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Customize', 'home-interior-decor' ); ?></a></p>
				</div>

				<div class="col card">
					<h2 class="title"><?php esc_html_e( 'Got theme support question?', 'home-interior-decor' ); ?></h2>
					<p><?php esc_html_e( 'Get genuine support from genuine people. Whether it\'s customization or compatibility, our seasoned developers deliver tailored solutions to your queries.', 'home-interior-decor' ) ?></p>
					<p><a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_SUPPORT_THEME_URL ); ?>" class="button button-primary"><?php esc_html_e( 'Support Forum', 'home-interior-decor' ); ?></a></p>
				</div>
			</div>
			<div class="theme-price col card">
				<div class="price-flex">
					<div class="price-content">
						<h3><?php esc_html_e( 'Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></h3>
						<p class="main-flash"><?php 
						  printf(
						    /* translators: 1: bold FLASH DEAL text, 2: discount code */
						    esc_html__( '%1$s - Get 20%% Discount on All Themes, Use code %2$s', 'home-interior-decor' ),
						    '<strong class="bold-text">' . esc_html__( 'FLASH DEAL', 'home-interior-decor' ) . '</strong>',
						    '<strong class="bold-text">' . esc_html__( 'QBSALE20', 'home-interior-decor' ) . '</strong>'
						  ); 
						  ?></p>
						 <p>
						  <del><?php echo esc_html__( '$59', 'home-interior-decor' ); ?></del>
						  <strong class="bold-price"><?php echo esc_html__( '$39', 'home-interior-decor' ); ?></strong>
						</p>
					</div>
					<div class="price-img">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-img.png" alt="theme-img" />
					</div>
				</div>
				<div class="main-pro-price">
					<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme price-pro" target="_blank"><?php esc_html_e( 'Upgrade To Premium Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></a>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Output the changelog screen.
 */
function home_interior_decor_changelog_screen() {
		global $wp_filesystem;
	?>
	<div id="tp_changelog" class="home-interior-decor-tabcontent">
	<div class="content-row">
		<div class="wrap about-wrap change-log">
			<?php
				$changelog_file = apply_filters( 'home_interior_decor_changelog_file', HOME_INTERIOR_DECOR_CHANGELOG_THEME_URL );
				// Check if the changelog file exists and is readable.
				if ( $changelog_file && is_readable( $changelog_file ) ) {
					WP_Filesystem();
					$changelog = $wp_filesystem->get_contents( $changelog_file );
					$changelog_list = home_interior_decor_parse_changelog( $changelog );

					echo wp_kses_post( $changelog_list );
				}
			?>
		</div>
		<div class="theme-price col card">
				<div class="price-flex">
					<div class="price-content">
						<h3><?php esc_html_e( 'Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></h3>
						<p class="main-flash"><?php 
						  printf(
						    /* translators: 1: bold FLASH DEAL text, 2: discount code */
						    esc_html__( '%1$s - Get 20%% Discount on All Themes, Use code %2$s', 'home-interior-decor' ),
						    '<strong class="bold-text">' . esc_html__( 'FLASH DEAL', 'home-interior-decor' ) . '</strong>',
						    '<strong class="bold-text">' . esc_html__( 'QBSALE20', 'home-interior-decor' ) . '</strong>'
						  ); 
						  ?></p>
						 <p>
						  <del><?php echo esc_html__( '$59', 'home-interior-decor' ); ?></del>
						  <strong class="bold-price"><?php echo esc_html__( '$39', 'home-interior-decor' ); ?></strong>
						</p>
					</div>
					<div class="price-img">
						<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-img.png" alt="theme-img" />
					</div>
				</div>
				<div class="main-pro-price">
					<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme price-pro" target="_blank"><?php esc_html_e( 'Upgrade To Premium Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></a>
				</div>
			</div>
	</div>
</div>
	<?php
}

/**
 * Parse changelog from readme file.
 * @param  string $content
 * @return string
 */
function home_interior_decor_parse_changelog( $content ) {
	// Explode content with ==  to juse separate main content to array of headings.
	$content = explode ( '== ', $content );

	$changelog_isolated = '';

	// Get element with 'Changelog ==' as starting string, i.e isolate changelog.
	foreach ( $content as $key => $value ) {
		if (strpos( $value, 'Changelog ==') === 0) {
	    	$changelog_isolated = str_replace( 'Changelog ==', '', $value );
	    }
	}

	// Now Explode $changelog_isolated to manupulate it to add html elements.
	$changelog_array = explode( '= ', $changelog_isolated );

	// Unset first element as it is empty.
	unset( $changelog_array[0] );

	$changelog = '<pre class="changelog">';

	foreach ( $changelog_array as $value) {
		// Replace all enter (\n) elements with </span><span> , opening and closing span will be added in next process.
		$value = preg_replace( '/\n+/', '</span><span>', $value );

		// Add openinf and closing div and span, only first span element will have heading class.
		$value = '<div class="block"><span class="heading">= ' . $value . '</span></div>';

		// Remove empty <span></span> element which newr formed at the end.
		$changelog .= str_replace( '<span></span>', '', $value );
	}

	$changelog .= '</pre>';

	return wp_kses_post( $changelog );
}

/**
 * Import Demo data for theme using catch themes demo import plugin
 */
function home_interior_decor_free_vs_pro() {
	?>
	<div id="tp_free_vs_pro" class="home-interior-decor-tabcontent">
	<div class="content-row">
		<div class="wrap about-wrap change-log">
			<p class="about-description"><?php esc_html_e( 'View Free vs Pro Table below:', 'home-interior-decor' ); ?></p>
			<div class="vs-theme-table">
				<table>
					<thead>
						<tr><th scope="col"></th>
							<th class="head" scope="col"><?php esc_html_e( 'Free Theme', 'home-interior-decor' ); ?></th>
							<th class="head" scope="col"><?php esc_html_e( 'Pro Theme', 'home-interior-decor' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><span><?php esc_html_e( 'Theme Demo Set Up', 'home-interior-decor' ); ?></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Additional Templates, Color options and Fonts', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Included Demo Content', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Section Ordering', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-no-alt"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Multiple Sections', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-no-alt"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Additional Plugins', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Premium Technical Support', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-no-alt"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Access to Support Forums', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-no-alt"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Free updates', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Unlimited Domains', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Responsive Design', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td headers="features" class="feature"><?php esc_html_e( 'Live Customizer', 'home-interior-decor' ); ?></td>
							<td><span class="dashicons dashicons-saved"></span></td>
							<td><span class="dashicons dashicons-saved"></span></td>
						</tr>
						<tr class="odd" scope="row">
							<td class="feature feature--empty"></td>
							<td class="feature feature--empty"></td>
							<td headers="comp-2" class="td-btn-2"><a class="sidebar-button single-btn" href="<?php echo esc_url(HOME_INTERIOR_DECOR_PRO_THEME_URL);?>" target="_blank"><?php esc_html_e( 'Go For Premium', 'home-interior-decor' ); ?></a></td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
		<div class="theme-price col card">
			<div class="price-flex">
				<div class="price-content">
					<h3><?php esc_html_e( 'Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></h3>
					<p class="main-flash"><?php 
					  printf(
					    /* translators: 1: bold FLASH DEAL text, 2: discount code */
					    esc_html__( '%1$s - Get 20%% Discount on All Themes, Use code %2$s', 'home-interior-decor' ),
					    '<strong class="bold-text">' . esc_html__( 'FLASH DEAL', 'home-interior-decor' ) . '</strong>',
					    '<strong class="bold-text">' . esc_html__( 'QBSALE20', 'home-interior-decor' ) . '</strong>'
					  ); 
					  ?></p>
					 <p>
					  <del><?php echo esc_html__( '$59', 'home-interior-decor' ); ?></del>
					  <strong class="bold-price"><?php echo esc_html__( '$39', 'home-interior-decor' ); ?></strong>
					</p>
				</div>
				<div class="price-img">
					<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-img.png" alt="theme-img" />
				</div>
			</div>
			<div class="main-pro-price">
				<a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ); ?>" class="pro-btn-theme price-pro" target="_blank"><?php esc_html_e( 'Upgrade To Premium Home Interior Decor WordPress Theme', 'home-interior-decor' ); ?></a>
			</div>
		</div>
	</div>
</div>
	<?php
}

function home_interior_decor_get_bundle() {
	?>
	<div id="tp_get_bundle" class="home-interior-decor-tabcontent">
		<div class="wrap about-wrap theme-main-bundle">
			<img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/theme-bundle.png" alt="theme-bundle" width="300" height="300" />
			<p class="bundle-link"><a target="_blank" href="<?php echo esc_url( HOME_INTERIOR_DECOR_THEME_BUNDLE ); ?>" class="button button-primary bundle-btn"><?php esc_html_e( 'Buy WordPress Theme Bundle (130+ Themes)', 'home-interior-decor' ); ?></a></p>
		</div>
	</div>
	<?php
}