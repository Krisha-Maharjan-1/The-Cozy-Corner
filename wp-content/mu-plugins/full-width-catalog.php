<?php
/*
Plugin Name: Full Width Product Catalog & Global Theme Cleanups
Description: Removes sidebars, close buttons, expands product grid, makes category cards fully clickable, and enforces a global Sticky Footer.
*/

defined('ABSPATH') || exit;

// 1. Force Theme Mod for Product Sidebar to false
add_action('init', function() {
    set_theme_mod('home_interior_decor_product_sidebar', false);
});

// 2. Set Shop Loop Columns to 4
add_filter('loop_shop_columns', function() {
    return 4;
});

// 3. Remove WooCommerce Sidebar Action
add_action('wp', function() {
    remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
});

// 4. Inject CSS to hide sidebars, remove closebtn, expand product grid, make category cards clickable, and enforce Sticky Footer
add_action('wp_head', function() {
    ?>
    <style id="full-width-shop-css">
        /* Hide sidebars and close buttons */
        .closebtn,
        a.closebtn,
        .mobile-menu a.closebtn,
        #theme-sidebar,
        .woocommerce-sidebar,
        aside.widget-area {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }
        .singlepage-main,
        .site-main {
            width: 100% !important;
            max-width: 100% !important;
            flex: 1 0 auto !important;
        }
        ul.products {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)) !important;
            gap: 24px !important;
            width: 100% !important;
        }
        ul.products::before,
        ul.products::after {
            content: none !important;
        }
        ul.products li.product {
            width: 100% !important;
            margin: 0 !important;
            float: none !important;
        }
        .product_cat_box {
            cursor: pointer !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        }
        .product_cat_box:hover {
            transform: translateY(-4px) !important;
        }
        .product_cat_card_link {
            display: block !important;
            width: 100% !important;
            height: 100% !important;
            text-decoration: none !important;
            color: inherit !important;
        }

        /* 📍 Global Sticky Footer Layout - Keeps footer pinned to the bottom of every page */
        html {
            height: 100% !important;
        }
        body {
            display: flex !important;
            flex-direction: column !important;
            min-height: 100vh !important;
            margin: 0 !important;
        }
        header[role="banner"],
        header {
            flex: 0 0 auto !important;
        }
        .site-content,
        .singlepage-main,
        .site-main,
        main,
        #tp_content,
        #content {
            flex: 1 0 auto !important;
        }
        footer#footer,
        footer.site-footer,
        footer {
            flex: 0 0 auto !important;
            margin-top: auto !important;
            width: 100% !important;
        }
    </style>
    <?php
});
