<?php
//about theme info
add_action( 'admin_menu', 'velvet_paws_gettingstarted_page' );
function velvet_paws_gettingstarted_page() {      
    add_theme_page( esc_html__('Velvet Paws', 'velvet-paws'), esc_html__('All About Velvet Paws', 'velvet-paws'), 'edit_theme_options', 'velvet_paws_mainpage', 'velvet_paws_content_main');   
}

// Add a Custom CSS file to WP Admin Area
function velvet_paws_admin_page_theme_style() {
   wp_enqueue_style('velvet-paws-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/getstarted/getstarted.css');
}
add_action('admin_enqueue_scripts', 'velvet_paws_admin_page_theme_style');

//About Theme Info
function velvet_paws_content_main() { 

    //custom function about theme customizer

    $return = add_query_arg( array()) ;
    $theme = wp_get_theme( 'velvet-paws' );
?>

<div class="theme-discount-banner">
    <h2><?php esc_html_e('🚀 Limited Time Offer – Flat 15% OFF on All Premium WordPress Themes! 🎉', 'velvet-paws'); ?></h2>
    <p><?php esc_html_e('Upgrade your website with our stunning, high-performance WordPress themes at an exclusive 15% discount! 💰✨', 'velvet-paws'); ?></p>
    
    <ul class="discount-benefits">
        <li>✅ <?php esc_html_e('SEO Optimized & Speed Fast 🚀', 'velvet-paws'); ?></li>
        <li>✅ <?php esc_html_e('Fully Responsive & Mobile-Friendly 📱', 'velvet-paws'); ?></li>
        <li>✅ <?php esc_html_e('Customizer Support for Easy Customization 🎨', 'velvet-paws'); ?></li>
        <li>✅ <?php esc_html_e('Premium Features & Regular Updates 🔥', 'velvet-paws'); ?></li>
    </ul>
    
    <p class="discount-code"><?php esc_html_e('👉 Use Code: ', 'velvet-paws'); ?> <span>SAVE15</span> <?php esc_html_e(' at Checkout', 'velvet-paws'); ?></p>
    
    <a href="https://cawpthemes.com/velvet-paws-premium-wordpress-theme/" class="cta-button"><?php esc_html_e('Shop Now 🚀', 'velvet-paws'); ?></a>
    
    <p class="offer-expiry"><?php esc_html_e('📅 Hurry! Offer ends soon.', 'velvet-paws'); ?></p>
</div>


<div class="admin-main-box">
    <div class="admin-left-box">
        <h2><?php esc_html_e( 'Welcome to Velvet Paws Theme', 'velvet-paws' ); ?> <span class="version"><?php $theme_info = wp_get_theme();
echo $theme_info->get( 'Version' );?></span></h2>
        <p><?php esc_html_e('CA WP Themes is a premium WordPress theme development company that provides high-quality themes for various types of websites. They specialize in creating themes for businesses, eCommerce, portfolios, blogs, and many more. Their themes are easy to use and customize, making them perfect for those who want to create a professional-looking website without any coding skills.','velvet-paws'); ?></p>
        <p><?php esc_html_e('CA WP Themes offers a wide range of themes that are designed to be responsive and compatible with the latest versions of WordPress. Our themes are also SEO optimized, ensuring that your website will rank well on search engines. They come with a variety of features such as customizable widgets, social media integration, and custom page templates.','velvet-paws'); ?></p>
        <p><?php esc_html_e('One of the unique things about CA WP Themes is their focus on providing excellent customer support. They have a dedicated team of support staff who are available 24/7 to help customers with any issues they may encounter. Their support team is knowledgeable and friendly, ensuring that customers receive the best possible experience.','velvet-paws'); ?></p>
    </div>
    <div class="admin-right-boxt">
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Buy Velvet Paws Premium Theme','velvet-paws'); ?></h4>
             <p><?php esc_html_e('Now the Premium Version is only at $39.99 with Lifetime Access!Grab the deal now!', 'velvet-paws'); ?></p>
            <div class="info-link">
                <a href="<?php echo esc_url( velvet_paws_PRO_URL ); ?>" target="_blank"> <?php esc_html_e( 'Upgrade to Pro', 'velvet-paws' ); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Premium Theme Demo','velvet-paws'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( velvet_paws_PRO_DEMO ); ?>" target="_blank"> <?php esc_html_e( 'Demo', 'velvet-paws' ); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Need Support? / Contact Us','velvet-paws'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( velvet_paws_PRO_SUPPORT ); ?>" target="_blank"> <?php esc_html_e( 'Contact Us', 'velvet-paws' ); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Documentation','velvet-paws'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( velvet_paws_PRO_DOCUMENTATION ); ?>" target="_blank"> <?php esc_html_e( 'Docs', 'velvet-paws' ); ?></a>
            </div>
        </div>
    </div>
</div>


<?php } ?>