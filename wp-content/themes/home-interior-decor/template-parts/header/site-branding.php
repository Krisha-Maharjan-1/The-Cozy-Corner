<?php
/*
* Display Logo and contact details
*/
?>

<?php if (get_theme_mod('home_interior_decor_top_header', true)) : ?>
    <div class="topbar py-2" style="background-color: #0b192c; text-align: center; color: #ffffff;">
      <div class="container">
        <p class="mb-0 fw-bold" style="letter-spacing: 0.8px; font-size: 14px; color: #ffffff;">
          ✨ Welcome to The Cozy Corner — Your Destination for Premium Home Decor & Furniture! ✨
        </p>
      </div>
    </div>
<?php endif; ?>

<div class="headerbox py-3">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-3 col-md-3">
        <div class="logo">
          <?php if( has_custom_logo() ) home_interior_decor_the_custom_logo(); ?>
          <?php if(get_theme_mod('home_interior_decor_site_title',true) == 1){ ?>
            <?php if (is_front_page() && is_home()) : ?>
              <h1 class="text-capitalize mb-0">
                  <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
              </h1> 
            <?php else : ?>
                <p class="text-capitalize site-title mb-0">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a>
                </p>
            <?php endif; ?>
          <?php }?>
          <?php $home_interior_decor_description = get_bloginfo( 'description', 'display' );
          if ( $home_interior_decor_description || is_customize_preview() ) : ?>
            <?php if(get_theme_mod('home_interior_decor_site_tagline',false)){ ?>
              <p class="site-description mb-0"><?php echo esc_html($home_interior_decor_description); ?></p>
            <?php }?>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-5 col-md-5">
        <?php if (class_exists('WooCommerce')): ?> 
          <div class="product-search">
            <form method="get" class="woocommerce-product-search" action="<?php echo esc_url(home_url('/')); ?>">
                <label for="product-search-field" class="screen-reader-text"><?php esc_html_e('Search for:', 'home-interior-decor'); ?></label>
                
                <button type="submit" class="search-icon">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </button>
                
                <input type="search" id="product-search-field" class="search-field" 
                    placeholder="<?php esc_attr_e('Search For Product...', 'home-interior-decor'); ?>" 
                    value="<?php echo esc_attr(get_search_query()); ?>" name="s" />
                <input type="hidden" name="post_type" value="product" />
                
                <button type="submit" class="search-button">
                    <?php esc_html_e('SEARCH', 'home-interior-decor'); ?>
                </button>
            </form>
          </div>
        <?php endif; ?>
      </div>
      <div class="header-details col-lg-4 col-md-4 text-end d-flex align-items-center justify-content-end gap-3">
        <?php if (class_exists('woocommerce')) : ?>
            <div class="user-acc d-inline-flex align-items-center">
                <i class="far fa-user pe-2"></i>
                <div class="user-text">
                  <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" aria-label="<?php esc_attr_e('My Account', 'home-interior-decor'); ?>">
                      <span class="login-text fw-bold"><?php esc_html_e('My Account', 'home-interior-decor'); ?></span>
                  </a>
                </div>
            </div>
        <?php endif; ?>

        <?php if (class_exists('woocommerce')) : ?>
            <?php if (class_exists('YITH_WCWL')) : ?>
                <p class="mb-0">
                  <a href="<?php echo esc_url(YITH_WCWL()->get_wishlist_url()); ?>" aria-label="<?php esc_attr_e('Wishlist', 'home-interior-decor'); ?>">
                      <i class="fas fa-heart"></i>
                  </a>
                </p>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (class_exists('woocommerce')) : ?>
          <span class="product-cart">
            <a href="<?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('Shopping Cart', 'home-interior-decor'); ?>" aria-label="<?php esc_attr_e('My Cart', 'home-interior-decor'); ?>">
                <i class="fas fa-shopping-basket"></i>
              <?php 
              $home_interior_decor_cart_count = WC()->cart->get_cart_contents_count(); 
              if ($home_interior_decor_cart_count > 0) : ?>
                  <span class="cart-count"><?php echo esc_html($home_interior_decor_cart_count); ?></span>
              <?php endif; ?>
            </a>
          </span>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>