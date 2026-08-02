<?php
/*
* Display Theme menus
*/

$home_interior_decor_sticky = get_theme_mod('home_interior_decor_sticky');
    $home_interior_decor_data_sticky = "false";
    if ($home_interior_decor_sticky) {
    $home_interior_decor_data_sticky = "true";
    }
    global $wp_customize;
?>
<style>
  a.closebtn {
    display: none !important;
  }
  @media (max-width: 991px) {
    .sidenav.active a.closebtn {
      display: block !important;
    }
  }
  .main-navigation ul {
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    margin: 0 !important;
    padding: 0 !important;
    list-style: none !important;
  }
  .main-navigation ul li {
    margin: 0 10px !important;
  }
  .main-navigation ul li a,
  .main-navigation a {
    font-size: 16px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    color: #111827 !important;
    padding: 8px 16px !important;
    border-radius: 6px !important;
    transition: all 0.2s ease-in-out !important;
    display: inline-block !important;
  }
  .main-navigation ul li a:hover,
  .main-navigation ul li a:focus,
  .main-navigation ul li.current-menu-item > a,
  .main-navigation ul li.current_page_item > a,
  .main-navigation ul li.current-menu-ancestor > a,
  .main-navigation a:hover,
  .main-navigation a:focus {
    color: #ffffff !important;
    background-color: #0b192c !important;
  }
</style>

<div class="menubar py-2 <?php if( is_user_logged_in() && !isset( $wp_customize ) ){ echo "login-user";} ?>" data-sticky="<?php echo esc_attr($home_interior_decor_data_sticky); ?>">
  	<div class="container">
  		<div class="row align-items-center">
  			<!-- Category Button Section -->
            <div class="col-lg-3 col-md-4 align-self-center my-md-0 my-2">
                <?php if (class_exists('WooCommerce')) : ?>
                    <button class="category-btn text-md-start text-center w-100 d-flex justify-content-between align-items-center" aria-haspopup="true" aria-expanded="false">
                        <span><?php echo esc_html(get_theme_mod('home_interior_decor_category_text', __('SHOP CATEGORIES', 'home-interior-decor'))); ?></span>
                        <i class="fa fa-bars"></i>
                    </button>
                    <div class="category-dropdown">
                        <?php
                        $args = array(
                            'number'     => absint(get_theme_mod('home_interior_decor_product_category_number')),
                            'orderby'    => 'title',
                            'order'      => 'ASC',
                            'hide_empty' => 0,
                            'parent'     => 0,
                        );
                        $home_interior_decor_product_categories = get_terms('product_cat', $args);
                        if (!empty($home_interior_decor_product_categories)) {
                            foreach ($home_interior_decor_product_categories as $product_category) { ?>
                                <li class="drp_dwn_menu">
                                    <a href="<?php echo esc_url(get_term_link($product_category)); ?>">
                                        <?php echo esc_html($product_category->name); ?>
                                    </a>
                                </li>
                            <?php }
                        } ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Centered Navigation Menu Section -->
            <div class="col-lg-9 col-md-8 align-self-center text-center">
		    	<div class="menubox align-self-center w-100">
		      		<div class="innermenubox">
			      			<div class="toggle-nav mobile-menu">
		            			<button onclick="home_interior_decor_menu_open_nav()" class="responsivetoggle"><i class="fas fa-bars"></i><span class="screen-reader-text"><?php esc_html_e('Open Button','home-interior-decor'); ?></span></button>
		          			</div>
	         	 		<div id="mySidenav" class="nav sidenav text-center w-100">
	            			<nav id="site-navigation" class="main-navigation text-center w-100" role="navigation" aria-label="<?php esc_attr_e( 'Top Menu', 'home-interior-decor' ); ?>">
				              	<?php 
				                  	wp_nav_menu( array(
					                    'theme_location' => 'primary-menu',
					                    'container_class' => 'main-menu clearfix text-center' ,
					                    'menu_class' => 'clearfix text-center d-flex justify-content-center',
					                    'items_wrap' => '<ul id="%1$s" class="%2$s mobile_nav">%3$s</ul>',
					                    'fallback_cb' => 'wp_page_menu',
				                  	) );
				              	 ?>
		            		</nav>
		          		</div>
	          			<div class="clearfix"></div>
	        		</div>
		    	</div>
		    </div>
  	</div>
</div>