<?php 
if (isset($_GET['import-demo']) && $_GET['import-demo'] == true) {

    
    // Function to install and activate plugins
    function home_interior_decor_import_demo_content() {

         // Display the preloader only for plugin installation
        echo '<div id="plugin-loader" style="display: flex; align-items: center; justify-content: center; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255, 255, 255, 0.8); z-index: 9999;">
                <img src="' . esc_url(get_template_directory_uri()) . '/assets/images/loader.png" alt="Loading..." width="60" height="60" />
              </div>';

        // Define the plugins you want to install and activate
        $plugins = array(
            array(
                'slug' => 'woocommerce',
                'file' => 'woocommerce/woocommerce.php',
                'url'  => 'https://downloads.wordpress.org/plugin/woocommerce.latest-stable.zip'
            ),
             array(
                'slug' => 'yith-woocommerce-wishlist',
                'file' => 'yith-woocommerce-wishlist/init.php',
                'url'  => 'https://downloads.wordpress.org/plugin/yith-woocommerce-wishlist.latest-stable.zip'
            ),
            array(
                'slug' => 'advanced-appointment-booking-scheduling',
                'file' => 'advanced-appointment-booking-scheduling/advanced-appointment-booking.php',
                'url'  => 'https://downloads.wordpress.org/plugin/advanced-appointment-booking-scheduling.zip'
            ),
        );

        // Include required files for plugin installation
        include_once(ABSPATH . 'wp-admin/includes/plugin-install.php');
        include_once(ABSPATH . 'wp-admin/includes/file.php');
        include_once(ABSPATH . 'wp-admin/includes/misc.php');
        include_once(ABSPATH . 'wp-admin/includes/class-wp-upgrader.php');

        // Loop through each plugin
        foreach ($plugins as $plugin) {
            $plugin_file = WP_PLUGIN_DIR . '/' . $plugin['file'];

            // Check if the plugin is installed
            if (!file_exists($plugin_file)) {
                // If the plugin is not installed, download and install it
                $upgrader = new Plugin_Upgrader();
                $result = $upgrader->install($plugin['url']);

                // Check for installation errors
                if (is_wp_error($result)) {
                    error_log('Plugin installation failed: ' . $plugin['slug'] . ' - ' . $result->get_error_message());
                    echo 'Error installing plugin: ' . esc_html($plugin['slug']) . ' - ' . esc_html($result->get_error_message());
                    continue;
                }
            }

            // If the plugin exists but is not active, activate it
            if (file_exists($plugin_file) && !is_plugin_active($plugin['file'])) {
                $result = activate_plugin($plugin['file']);

                // Check for activation errors
                if (is_wp_error($result)) {
                    error_log('Plugin activation failed: ' . $plugin['slug'] . ' - ' . $result->get_error_message());
                    echo 'Error activating plugin: ' . esc_html($plugin['slug']) . ' - ' . esc_html($result->get_error_message());
                }
            }
        }

        // Hide the preloader after the process is complete
        echo '<script type="text/javascript">
                document.getElementById("plugin-loader").style.display = "none";
              </script>';

        // Add filter to skip WooCommerce setup wizard after activation
        add_filter('woocommerce_prevent_automatic_wizard_redirect', '__return_true');
    }

    // Call the import function
    home_interior_decor_import_demo_content();

    // ------- Create Nav Menu --------
$home_interior_decor_menuname = 'Main Menus';
$home_interior_decor_bpmenulocation = 'primary-menu';
$home_interior_decor_menu_exists = wp_get_nav_menu_object($home_interior_decor_menuname);

if (!$home_interior_decor_menu_exists) {
    $home_interior_decor_menu_id = wp_create_nav_menu($home_interior_decor_menuname);

    // Create Home Page
    $home_interior_decor_home_title = 'Home';
    $home_interior_decor_home = array(
        'post_type' => 'page',
        'post_title' => $home_interior_decor_home_title,
        'post_content' => '',
        'post_status' => 'publish',
        'post_author' => 1,
        'post_slug' => 'home'
    );
    $home_interior_decor_home_id = wp_insert_post($home_interior_decor_home);

    // Assign Home Page Template
    add_post_meta($home_interior_decor_home_id, '_wp_page_template', 'page-template/front-page.php');

    // Update options to set Home Page as the front page
    update_option('page_on_front', $home_interior_decor_home_id);
    update_option('show_on_front', 'page');

    // Add Home Page to Menu
    wp_update_nav_menu_item($home_interior_decor_menu_id, 0, array(
        'menu-item-title' => __('Home', 'home-interior-decor'),
        'menu-item-classes' => 'home',
        'menu-item-url' => home_url('/'),
        'menu-item-status' => 'publish',
        'menu-item-object-id' => $home_interior_decor_home_id,
        'menu-item-object' => 'page',
        'menu-item-type' => 'post_type'
    ));

    // Create About Us Page with Dummy Content
    $home_interior_decor_about_title = 'About Us';
    $home_interior_decor_about_content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...<br>

             Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text.<br> 

                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
    $home_interior_decor_about = array(
        'post_type' => 'page',
        'post_title' => $home_interior_decor_about_title,
        'post_content' => $home_interior_decor_about_content,
        'post_status' => 'publish',
        'post_author' => 1,
        'post_slug' => 'about-us'
    );
    $home_interior_decor_about_id = wp_insert_post($home_interior_decor_about);

    // Add About Us Page to Menu
    wp_update_nav_menu_item($home_interior_decor_menu_id, 0, array(
        'menu-item-title' => __('About Us', 'home-interior-decor'),
        'menu-item-classes' => 'about-us',
        'menu-item-url' => home_url('/about-us/'),
        'menu-item-status' => 'publish',
        'menu-item-object-id' => $home_interior_decor_about_id,
        'menu-item-object' => 'page',
        'menu-item-type' => 'post_type'
    ));

    // Create Services Page with Dummy Content
    $home_interior_decor_services_title = 'Services';
    $home_interior_decor_services_content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...<br>

             Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text.<br> 

                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
    $home_interior_decor_services = array(
        'post_type' => 'page',
        'post_title' => $home_interior_decor_services_title,
        'post_content' => $home_interior_decor_services_content,
        'post_status' => 'publish',
        'post_author' => 1,
        'post_slug' => 'services'
    );
    $home_interior_decor_services_id = wp_insert_post($home_interior_decor_services);

    // Add Services Page to Menu
    wp_update_nav_menu_item($home_interior_decor_menu_id, 0, array(
        'menu-item-title' => __('Services', 'home-interior-decor'),
        'menu-item-classes' => 'services',
        'menu-item-url' => home_url('/services/'),
        'menu-item-status' => 'publish',
        'menu-item-object-id' => $home_interior_decor_services_id,
        'menu-item-object' => 'page',
        'menu-item-type' => 'post_type'
    ));

    // Create Pages Page with Dummy Content
    $home_interior_decor_pages_title = 'Pages';
    $home_interior_decor_pages_content = '<h2>Our Pages</h2>
    <p>Explore all the pages we have on our website. Find information about our services, company, and more.</p>';
    $home_interior_decor_pages = array(
        'post_type' => 'page',
        'post_title' => $home_interior_decor_pages_title,
        'post_content' => $home_interior_decor_pages_content,
        'post_status' => 'publish',
        'post_author' => 1,
        'post_slug' => 'pages'
    );
    $home_interior_decor_pages_id = wp_insert_post($home_interior_decor_pages);

    // Add Pages Page to Menu
    wp_update_nav_menu_item($home_interior_decor_menu_id, 0, array(
        'menu-item-title' => __('Pages', 'home-interior-decor'),
        'menu-item-classes' => 'pages',
        'menu-item-url' => home_url('/pages/'),
        'menu-item-status' => 'publish',
        'menu-item-object-id' => $home_interior_decor_pages_id,
        'menu-item-object' => 'page',
        'menu-item-type' => 'post_type'
    ));

    // Create Contact Page with Dummy Content
    $home_interior_decor_contact_title = 'Contact';
    $home_interior_decor_contact_content = 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam...<br>

             Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry standard dummy text ever since the 1500, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960 with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.<br> 

                There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which dont look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isnt anything embarrassing hidden in the middle of text.<br> 

                All the Lorem Ipsum generators on the Internet tend to repeat predefined chunks as necessary, making this the first true generator on the Internet. It uses a dictionary of over 200 Latin words, combined with a handful of model sentence structures, to generate Lorem Ipsum which looks reasonable. The generated Lorem Ipsum is therefore always free from repetition, injected humour, or non-characteristic words etc.';
    $home_interior_decor_contact = array(
        'post_type' => 'page',
        'post_title' => $home_interior_decor_contact_title,
        'post_content' => $home_interior_decor_contact_content,
        'post_status' => 'publish',
        'post_author' => 1,
        'post_slug' => 'contact'
    );
    $home_interior_decor_contact_id = wp_insert_post($home_interior_decor_contact);

    // Add Contact Page to Menu
    wp_update_nav_menu_item($home_interior_decor_menu_id, 0, array(
        'menu-item-title' => __('Contact', 'home-interior-decor'),
        'menu-item-classes' => 'contact',
        'menu-item-url' => home_url('/contact/'),
        'menu-item-status' => 'publish',
        'menu-item-object-id' => $home_interior_decor_contact_id,
        'menu-item-object' => 'page',
        'menu-item-type' => 'post_type'
    ));

    // Set the menu location if it's not already set
    if (!has_nav_menu($home_interior_decor_bpmenulocation)) {
        $locations = get_theme_mod('nav_menu_locations'); // Use 'nav_menu_locations' to get locations array
        if (empty($locations)) {
            $locations = array();
        }
        $locations[$home_interior_decor_bpmenulocation] = $home_interior_decor_menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }
}

        //---Header--//
        set_theme_mod('home_interior_decor_topbar_text', 'Welcome back our International Decor Shop WP Theme');
        set_theme_mod('home_interior_decor_delivery_text', 'Free Express International Delivery');
        set_theme_mod('home_interior_decor_order_return_text', '+ Easy returns');
        set_theme_mod('home_interior_decor_order_return_link', '#');
        set_theme_mod('home_interior_decor_support_option', '#');
        set_theme_mod('home_interior_decor_category_text', 'SHOP CATEGORIES');
        set_theme_mod('home_interior_decor_help_center_text', 'Help Center');
        set_theme_mod('home_interior_decor_help_center_link', '#');
        set_theme_mod('home_interior_decor_order_tracking_text', 'Track Order');
        set_theme_mod('home_interior_decor_order_tracking_link', '#');

        set_theme_mod('home_interior_decor_facebook_new_tab', true);
        set_theme_mod('home_interior_decor_facebook_url', '#');
        set_theme_mod('home_interior_decor_facebook_icon', 'fab fa-facebook');

        set_theme_mod('home_interior_decor_header_ins_new_tab', true);
        set_theme_mod('home_interior_decor_instagram_url', '#');
        set_theme_mod('home_interior_decor_instagram_icon', 'fab fa-instagram');

        set_theme_mod('home_interior_decor_linkedin_new_tab', true);
        set_theme_mod('home_interior_decor_linkedin_url', '#');
        set_theme_mod('home_interior_decor_linkedin_icon', 'fab fa-linkedin');

        set_theme_mod('home_interior_decor_header_twt_new_tab', true);
        set_theme_mod('home_interior_decor_twitter_url', '#');
        set_theme_mod('home_interior_decor_twitter_icon', 'fab fa-twitter');

        set_theme_mod('home_interior_decor_youtube_new_tab', true);
        set_theme_mod('home_interior_decor_youtube_url', '#');
        set_theme_mod('home_interior_decor_youtube_icon', 'fab fa-youtube');

        // Slider Section
        set_theme_mod('home_interior_decor_slider_arrows', true);
        set_theme_mod('home_interior_decor_slider_short_heading', '25% Discount');
        set_theme_mod('home_interior_decor_btn_text1', 'Explore More');
        set_theme_mod('home_interior_decor_btn_link1', '#');

        for ($i = 1; $i <= 4; $i++) {
            $home_interior_decor_title = 'Luxury Living Room Sofa for Home Decor';
            $home_interior_decor_content = 'It is a long established fact that a reader will be distracted by the readablecontent';

            // Create post object
            $my_post = array(
                'post_title'    => wp_strip_all_tags($home_interior_decor_title),
                'post_content'  => $home_interior_decor_content,
                'post_status'   => 'publish',
                'post_type'     => 'page',
            );

            /// Insert the post into the database
            $post_id = wp_insert_post($my_post);

            if ($post_id) {
                // Set the theme mod for the slider page
                set_theme_mod('home_interior_decor_slider_page' . $i, $post_id);

                $image_url = get_template_directory_uri() . '/assets/images/slider-img.png';
                $image_id = media_sideload_image($image_url, $post_id, null, 'id');

                if (!is_wp_error($image_id)) {
                    // Set the downloaded image as the post's featured image
                    set_post_thumbnail($post_id, $image_id);
                }
            }
        }


         // banner 1
        set_theme_mod('home_interior_decor_discount_sale_img1', get_template_directory_uri().'/assets/images/banner-1.png' );
        set_theme_mod('home_interior_decor_product_sale_discount_title1', 'Tripod Floor Lamp with Jute Shade');
        set_theme_mod('home_interior_decor_product_btn_text1', 'EXPLORE MORE');
        set_theme_mod('home_interior_decor_product_btn_link1', '#');
        set_theme_mod('home_interior_decor_product_sale_discount', '25% OFF');

        // banner 2
        set_theme_mod('home_interior_decor_discount_sale_img2', get_template_directory_uri().'/assets/images/banner-2.png' );
        set_theme_mod('home_interior_decor_product_sale_discount_title2', 'Candles Premium Scented Organic Aroma ');
        set_theme_mod('home_interior_decor_topproduct_title2', 'It is a long established fact that a reader');
        set_theme_mod('home_interior_decor_product_btn_text2', 'EXPLORE MORE');
        set_theme_mod('home_interior_decor_product_btn_link2', '#');


       // Product Category section
        set_theme_mod('home_interior_decor_product_heading', 'Shop By Category');
        set_theme_mod('home_interior_decor_num_of_categories', '6');

        // Delete default 'Uncategorized' category if it exists
        $home_interior_decor_uncategorized_term = get_term_by('name', 'Uncategorized', 'product_cat');
        if ($home_interior_decor_uncategorized_term) {
            wp_delete_term($home_interior_decor_uncategorized_term->term_id, 'product_cat');
        }

        // Define categories and their products
        $home_interior_decor_product_category = array(
            'Lighting' => array('Product 1', 'Product 2'),
            'Mirrors' => array('Product 3', 'Product 4'),
            'Wall Decor' => array('Product 5', 'Product 6'),
            'Rugs' => array('Product 7', 'Product 8'),
            'Frames' => array('Product 9', 'Product 10'),
            'Vases' => array('Product 11', 'Product 12'),
        );

        $upload_dir = wp_upload_dir();
        if (!function_exists('WP_Filesystem')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
        }
        WP_Filesystem();
        global $wp_filesystem;

        $k = 1;
        foreach ($home_interior_decor_product_category as $category_name => $product_names) {

            // Insert product category
            $content = 'Lorem ipsum dolor sit amet.';
            $parent_category = wp_insert_term(
                $category_name,
                'product_cat',
                array(
                    'description' => $content,
                    'slug'        => 'product_cat' . $k
                )
            );

            if (is_wp_error($parent_category)) {
                continue;
            }

            $term_id = $parent_category['term_id'];

            // Upload and assign category image
            $image_path = get_template_directory() . '/assets/images/product-cat' . $k . '.png';
            if (file_exists($image_path)) {
                $image_data = file_get_contents($image_path);
                $filename = 'product-cat' . $k . '.png';
                $file = trailingslashit($upload_dir['path']) . $filename;

                if ($wp_filesystem->put_contents($file, $image_data, FS_CHMOD_FILE)) {
                    $wp_filetype = wp_check_filetype($filename, null);
                    $attachment = array(
                        'post_mime_type' => $wp_filetype['type'],
                        'post_title'     => sanitize_file_name($filename),
                        'post_content'   => '',
                        'post_status'    => 'inherit',
                    );

                    $attach_id = wp_insert_attachment($attachment, $file);
                    require_once ABSPATH . 'wp-admin/includes/image.php';
                    $attach_data = wp_generate_attachment_metadata($attach_id, $file);
                    wp_update_attachment_metadata($attach_id, $attach_data);

                    // Use updated function
                    update_term_meta($term_id, 'thumbnail_id', $attach_id);
                }
            }

            // Create products
            foreach ($product_names as $product_title) {
                $product_content = 'Te obtinuit ut adepto satis somno.';
                $post_id = wp_insert_post(array(
                    'post_title'   => wp_strip_all_tags($product_title),
                    'post_content' => $product_content,
                    'post_status'  => 'publish',
                    'post_type'    => 'product',
                ));

                if ($post_id) {
                    wp_set_object_terms($post_id, 'product_cat' . $k, 'product-cat', true);
                    update_post_meta($post_id, '_regular_price', '52');
                    update_post_meta($post_id, '_sale_price', '32');
                    update_post_meta($post_id, '_price', '32');

                    // Upload and set product image
                    $slug = sanitize_title($product_title);
                    $product_image_path = get_template_directory() . '/assets/images/product-cat' . $slug . '.png';

                    if (file_exists($product_image_path)) {
                        $product_image_data = file_get_contents($product_image_path);
                        $product_filename = $slug . '.png';
                        $product_file = trailingslashit($upload_dir['path']) . $product_filename;

                        if ($wp_filesystem->put_contents($product_file, $product_image_data, FS_CHMOD_FILE)) {
                            $wp_filetype = wp_check_filetype($product_filename, null);
                            $attachment = array(
                                'post_mime_type' => $wp_filetype['type'],
                                'post_title'     => sanitize_file_name($product_filename),
                                'post_status'    => 'inherit',
                            );

                            $attach_id = wp_insert_attachment($attachment, $product_file, $post_id);
                            require_once ABSPATH . 'wp-admin/includes/image.php';
                            $attach_data = wp_generate_attachment_metadata($attach_id, $product_file);
                            wp_update_attachment_metadata($attach_id, $attach_data);

                            set_post_thumbnail($post_id, $attach_id);
                        }
                    }
                }
            }

            $k++;
        }

    }
?>