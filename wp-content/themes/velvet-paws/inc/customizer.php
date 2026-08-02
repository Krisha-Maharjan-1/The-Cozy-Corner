<?php
/**
 * Add custom settings and controls to the WordPress Customizer
 */


//---------------------Code to add the Upgrade to Pro button in the Customizer----------

function velvet_paws_customize_register_btn( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    get_template_part('inc/customizer-button/upsell-section');

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial( 'blogname', array(
            'selector'        => '.site-title a',
            'render_callback' => 'velvet_paws_customize_partial_blogname',
        ) );
        $wp_customize->selective_refresh->add_partial( 'blogdescription', array(
            'selector'        => '.site-description',
            'render_callback' => 'velvet_paws_customize_partial_blogdescription',
        ) );
    }

    $wp_customize->register_section_type( 'velvet_paws_Customize_Upsell_Section' );

    // Register section.
    $wp_customize->add_section(
        new velvet_paws_Customize_Upsell_Section(
            $wp_customize,
            'theme_upsell',
            array(
                'title'    => esc_html__( 'Velvet Paws Pro', 'velvet-paws' ),
                'pro_text' => esc_html__( 'Upgrade To Pro', 'velvet-paws' ),
                'pro_url'  => 'https://cawpthemes.com/velvet-paws-premium-wordpress-theme/',
                'priority' => 1,
            )
        )
    );
}
add_action( 'customize_register', 'velvet_paws_customize_register_btn' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function velvet_paws_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function velvet_paws_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function velvet_paws_customize_preview_js() {
    wp_enqueue_script( 'velvet-paws-customizer', get_template_directory_uri() . '/inc/customizer-button/customizer.js', array( 'customize-preview' ), '20151215', true );
}
add_action( 'customize_preview_init', 'velvet_paws_customize_preview_js' );

/**
 * Customizer control scripts and styles.
 *
 * @since 1.0.0
 */
function velvet_paws_customizer_control_scripts() {

    wp_enqueue_style( 'velvet-paws-customize-controls', get_template_directory_uri() . '/inc/customizer-button/customize-controls.css', '', '1.0.0' );

    wp_enqueue_script( 'velvet-paws-customize-controls', get_template_directory_uri() . '/inc/customizer-button/customize-controls.js', array( 'customize-controls' ), '1.0.0', true );
}
add_action( 'customize_controls_enqueue_scripts', 'velvet_paws_customizer_control_scripts', 0 );


//-----Code to add the Upgrade to Pro button in the Customizer End----------


//------------------Theme Information--------------------

function velvet_paws_customize_register( $wp_customize ) {


      // Add a custom setting for the Site Identity color
  $wp_customize->add_setting( 'velvet_paws_site_identity_color', array(
    'default' => '#000',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'velvet_paws_site_identity_color', array(
    'label' => __( 'Site Identity Color', 'velvet-paws' ),
    'section' => 'title_tagline',
    'settings' => 'velvet_paws_site_identity_color',
  ) ) );


  // Add a custom setting for the Site Identity color
  $wp_customize->add_setting( 'velvet_paws_site_identity_tagline_color', array(
    'default' => '#000',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'velvet_paws_site_identity_tagline_color', array(
    'label' => __( 'Tagline Color', 'velvet-paws' ),
    'section' => 'title_tagline',
    'settings' => 'velvet_paws_site_identity_tagline_color',
  ) ) );

//------------------Site Identity Ends---------------------


  
  // Add a custom setting for the primary color
  $wp_customize->add_setting( 'velvet_paws_primary_color', array(
    'default' => '#000',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'velvet_paws_primary_color', array(
    'label' => __( 'Primary Color', 'velvet-paws' ),
    'section' => 'colors',
    'settings' => 'velvet_paws_primary_color',
  ) ) );

  //----------Home Front Page-----------------

  $wp_customize->add_panel( 'velvet_paws_panel', array(
    'title'    => __( 'Front Page Settings', 'velvet-paws' ),
    'priority' => 6,
  ) );

/*--------------------------------------------------------------
Top Bar Section
--------------------------------------------------------------*/

$wp_customize->add_section( 'velvet_paws_topbar_section', array(
    'title'    => __( 'Top Bar', 'velvet-paws' ),
    'panel'    => 'velvet_paws_panel',
    'priority' => 10,
) );

/* Enable */

$wp_customize->add_setting( 'velvet_paws_topbar_enable', array(
    'default'           => true,
    'sanitize_callback' => 'wp_validate_boolean',
) );

$wp_customize->add_control( 'velvet_paws_topbar_enable', array(
    'label'   => __( 'Enable Top Bar', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'checkbox',
) );

/* Welcome Text */

$wp_customize->add_setting( 'velvet_paws_topbar_text', array(
    'default'           => __( 'Welcome to Velvet Paws - Where Every Cat Feels Loved', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_topbar_text', array(
    'label'   => __( 'Welcome Text', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'text',
) );

/* Opening Hours */

$wp_customize->add_setting( 'velvet_paws_topbar_hours', array(
    'default'           => __( 'Mon - Sat : 9:00 AM - 7:00 PM', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_topbar_hours', array(
    'label'   => __( 'Opening Hours', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'text',
) );

/* Button Text */

$wp_customize->add_setting( 'velvet_paws_topbar_btn_text', array(
    'default'           => __( 'Book a Visit', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_topbar_btn_text', array(
    'label'   => __( 'Button Text', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'text',
) );

/* Button URL */

$wp_customize->add_setting( 'velvet_paws_topbar_btn_link', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( 'velvet_paws_topbar_btn_link', array(
    'label'   => __( 'Button Link', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'url',
) );

/* Facebook */

$wp_customize->add_setting( 'velvet_paws_topbar_facebook', array(
    'default'           => 'https://facebook.com',
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( 'velvet_paws_topbar_facebook', array(
    'label'   => __( 'Facebook URL', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'url',
) );

/* Instagram */

$wp_customize->add_setting( 'velvet_paws_topbar_instagram', array(
    'default'           => 'https://instagram.com',
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( 'velvet_paws_topbar_instagram', array(
    'label'   => __( 'Instagram URL', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'url',
) );

/* X (Twitter) */

$wp_customize->add_setting( 'velvet_paws_topbar_twitter', array(
    'default'           => 'https://x.com',
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( 'velvet_paws_topbar_twitter', array(
    'label'   => __( 'X (Twitter) URL', 'velvet-paws' ),
    'section' => 'velvet_paws_topbar_section',
    'type'    => 'url',
) );

//---------------- Hero Section ----------------//

$wp_customize->add_section('velvet_paws_hero_section', array(
    'title' => __('Hero Section', 'velvet-paws'),
    'panel' => 'velvet_paws_panel',
));

/* Enable */

$wp_customize->add_setting('velvet_paws_hero_enable', array(
    'default'           => true,
    'sanitize_callback' => 'wp_validate_boolean',
));

$wp_customize->add_control('velvet_paws_hero_enable', array(
    'label'   => __('Enable Hero Section', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'checkbox',
));

/* Badge */

$wp_customize->add_setting('velvet_paws_hero_badge', array(
    'default'           => __('Trusted by Cat Lovers', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_hero_badge', array(
    'label'   => __('Hero Badge', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'text',
));

/* Heading */

$wp_customize->add_setting('velvet_paws_hero_title', array(
    'default'           => __('Luxury Care For Your Lovely Cats', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_hero_title', array(
    'label'   => __('Hero Title', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'text',
));

/* Description */

$wp_customize->add_setting('velvet_paws_hero_desc', array(
    'default'           => __('Discover premium cat care, grooming services, adoption stories, and expert advice for every feline companion.', 'velvet-paws'),
    'sanitize_callback' => 'wp_kses_post',
));

$wp_customize->add_control('velvet_paws_hero_desc', array(
    'label'   => __('Hero Description', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'textarea',
));

/* Primary Button */

$wp_customize->add_setting('velvet_paws_hero_btn_text', array(
    'default'           => __('Adopt Now', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_hero_btn_text', array(
    'label'   => __('Primary Button Text', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'text',
));

$wp_customize->add_setting('velvet_paws_hero_btn_link', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control('velvet_paws_hero_btn_link', array(
    'label'   => __('Primary Button Link', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'url',
));

/* Secondary Button */

$wp_customize->add_setting('velvet_paws_hero_btn2_text', array(
    'default'           => __('Learn More', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_hero_btn2_text', array(
    'label'   => __('Secondary Button Text', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'text',
));

$wp_customize->add_setting('velvet_paws_hero_btn2_link', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control('velvet_paws_hero_btn2_link', array(
    'label'   => __('Secondary Button Link', 'velvet-paws'),
    'section' => 'velvet_paws_hero_section',
    'type'    => 'url',
));

/* Hero Image */

$wp_customize->add_setting('velvet_paws_hero_image', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'velvet_paws_hero_image',
        array(
            'label'   => __('Hero Image', 'velvet-paws'),
            'section' => 'velvet_paws_hero_section',
        )
    )
);

/* Hero Statistics */

$wp_customize->add_setting('velvet_paws_hero_stats_number', array(
    'default'           => 3,
    'sanitize_callback' => 'absint',
));

$wp_customize->add_control('velvet_paws_hero_stats_number', array(
    'label'       => __('Number of Statistics', 'velvet-paws'),
    'section'     => 'velvet_paws_hero_section',
    'type'        => 'number',
    'input_attrs' => array(
        'min' => 1,
        'max' => 3,
    ),
));

for ($i = 1; $i <= 3; $i++) {

    $wp_customize->add_setting('velvet_paws_hero_stat_value' . $i, array(
        'default'           => ($i == 1) ? '5K+' : (($i == 2) ? '20+' : '24/7'),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('velvet_paws_hero_stat_value' . $i, array(
        'label'   => sprintf(__('Stat %d Value', 'velvet-paws'), $i),
        'section' => 'velvet_paws_hero_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('velvet_paws_hero_stat_label' . $i, array(
        'default'           => ($i == 1) ? __('Happy Cats', 'velvet-paws') : (($i == 2) ? __('Cat Breeds', 'velvet-paws') : __('Expert Support', 'velvet-paws')),
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('velvet_paws_hero_stat_label' . $i, array(
        'label'   => sprintf(__('Stat %d Label', 'velvet-paws'), $i),
        'section' => 'velvet_paws_hero_section',
        'type'    => 'text',
    ));
}

//---------------- About Section ----------------//

$wp_customize->add_section('velvet_paws_about_section', array(
    'title' => __('About Section', 'velvet-paws'),
    'panel' => 'velvet_paws_panel',
));

/* Enable */

$wp_customize->add_setting('velvet_paws_about_enable', array(
    'default'           => true,
    'sanitize_callback' => 'wp_validate_boolean',
));

$wp_customize->add_control('velvet_paws_about_enable', array(
    'label'   => __('Enable About Section', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'checkbox',
));

/* Badge */

$wp_customize->add_setting('velvet_paws_about_badge', array(
    'default'           => __('About Velvet Paws', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_about_badge', array(
    'label'   => __('Section Badge', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'text',
));

/* Heading */

$wp_customize->add_setting('velvet_paws_about_title', array(
    'default'           => __('A Loving Place Where Every Cat Feels at Home', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_about_title', array(
    'label'   => __('Section Heading', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'text',
));

/* Description */

$wp_customize->add_setting('velvet_paws_about_desc', array(
    'default'           => __('At Velvet Paws, we are passionate about providing exceptional care, expert guidance, and a safe environment for cats. Whether you are looking for grooming tips, adoption support, or trusted feline care, we are here to help every step of the way.', 'velvet-paws'),
    'sanitize_callback' => 'wp_kses_post',
));

$wp_customize->add_control('velvet_paws_about_desc', array(
    'label'   => __('Description', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'textarea',
));

/* Main Image */

$wp_customize->add_setting('velvet_paws_about_image', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'velvet_paws_about_image',
        array(
            'label'   => __('Main Image', 'velvet-paws'),
            'section' => 'velvet_paws_about_section',
        )
    )
);

/* Small Image */

$wp_customize->add_setting('velvet_paws_about_image2', array(
    'default'           => '',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control(
    new WP_Customize_Image_Control(
        $wp_customize,
        'velvet_paws_about_image2',
        array(
            'label'   => __('Small Floating Image', 'velvet-paws'),
            'section' => 'velvet_paws_about_section',
        )
    )
);

/* Button */

$wp_customize->add_setting('velvet_paws_about_btn_text', array(
    'default'           => __('Learn More', 'velvet-paws'),
    'sanitize_callback' => 'sanitize_text_field',
));

$wp_customize->add_control('velvet_paws_about_btn_text', array(
    'label'   => __('Button Text', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'text',
));

$wp_customize->add_setting('velvet_paws_about_btn_link', array(
    'default'           => '#',
    'sanitize_callback' => 'esc_url_raw',
));

$wp_customize->add_control('velvet_paws_about_btn_link', array(
    'label'   => __('Button Link', 'velvet-paws'),
    'section' => 'velvet_paws_about_section',
    'type'    => 'url',
));

/* Features */

for ($i = 1; $i <= 3; $i++) {

    $default = '';

    switch ($i) {
        case 1:
            $default = __('Experienced Cat Specialists', 'velvet-paws');
            break;

        case 2:
            $default = __('Safe & Comfortable Environment', 'velvet-paws');
            break;

        case 3:
            $default = __('Personalized Love & Care', 'velvet-paws');
            break;
    }

    $wp_customize->add_setting('velvet_paws_about_feature' . $i, array(
        'default'           => $default,
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('velvet_paws_about_feature' . $i, array(
        'label'   => sprintf(__('Feature %d', 'velvet-paws'), $i),
        'section' => 'velvet_paws_about_section',
        'type'    => 'text',
    ));
}

//---------------- Blog Section ----------------//

$wp_customize->add_section( 'velvet_paws_blog_section', array(
    'title' => __( 'Blog Section', 'velvet-paws' ),
    'panel' => 'velvet_paws_panel',
) );

/* Enable */

$wp_customize->add_setting( 'velvet_paws_blog_enable', array(
    'default'           => true,
    'sanitize_callback' => 'wp_validate_boolean',
) );

$wp_customize->add_control( 'velvet_paws_blog_enable', array(
    'label'   => __( 'Enable Blog Section', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'checkbox',
) );

/* Badge */

$wp_customize->add_setting( 'velvet_paws_blog_badge', array(
    'default'           => __( 'Latest Articles', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_blog_badge', array(
    'label'   => __( 'Section Badge', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'text',
) );

/* Heading */

$wp_customize->add_setting( 'velvet_paws_blog_title', array(
    'default'           => __( 'Helpful Guides & Inspiring Stories for Every Cat Lover', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_blog_title', array(
    'label'   => __( 'Section Heading', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'text',
) );

/* Description */

$wp_customize->add_setting( 'velvet_paws_blog_desc', array(
    'default'           => __( 'Discover expert care tips, health advice, grooming guides and heartwarming stories to help your feline companion live a happier and healthier life.', 'velvet-paws' ),
    'sanitize_callback' => 'wp_kses_post',
) );

$wp_customize->add_control( 'velvet_paws_blog_desc', array(
    'label'   => __( 'Section Description', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'textarea',
) );

/* Number of Posts */

$wp_customize->add_setting( 'velvet_paws_blog_posts', array(
    'default'           => 3,
    'sanitize_callback' => 'absint',
) );

$wp_customize->add_control( 'velvet_paws_blog_posts', array(
    'label'       => __( 'Number of Posts', 'velvet-paws' ),
    'section'     => 'velvet_paws_blog_section',
    'type'        => 'number',
    'input_attrs' => array(
        'min' => 3,
        'max' => 6,
    ),
) );

/* Button Text */

$wp_customize->add_setting( 'velvet_paws_blog_button_text', array(
    'default'           => __( 'View All Articles', 'velvet-paws' ),
    'sanitize_callback' => 'sanitize_text_field',
) );

$wp_customize->add_control( 'velvet_paws_blog_button_text', array(
    'label'   => __( 'Button Text', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'text',
) );

/* Button Link */

$wp_customize->add_setting( 'velvet_paws_blog_button_link', array(
    'default'           => home_url( '/blog/' ),
    'sanitize_callback' => 'esc_url_raw',
) );

$wp_customize->add_control( 'velvet_paws_blog_button_link', array(
    'label'   => __( 'Button Link', 'velvet-paws' ),
    'section' => 'velvet_paws_blog_section',
    'type'    => 'url',
) );


//------------------------Blog Page Settings--------------------------


  $wp_customize->add_section( 'velvet_paws_blogpage_settings', array(
        'title'    => __( 'Blog Page Settings', 'velvet-paws' ),
        'panel'    => 'velvet_paws_panel',
    ) );

    //--------------Section One Title-----------------------

    $wp_customize->add_setting('velvet_paws_blogpage_title',array(
      'default' => '',
      'sanitize_callback' => 'sanitize_text_field'
    )
  );
  $wp_customize->add_control('velvet_paws_blogpage_title',array(
      'label' => __('Blog Page Title','velvet-paws'),
      'section' => 'velvet_paws_blogpage_settings',
      'setting' => 'velvet_paws_blogpage_title',
      'type'    => 'text'
    )
  ); 

  //-----------Category------------

  $categories = get_categories();
  $cats = array();
  $i = 0;
  foreach($categories as $category){
    if($i==0){
      $default = $category->name;
      $i++;
    }
    $cats[$category->name] = $category->name;
  }

  $wp_customize->add_setting('velvet_paws_blogpage_category',array(
  'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('velvet_paws_blogpage_category',array(
    'type'    => 'select',
    'choices' => $cats,
    'label' => __('Select Category to Display Post on Blog Page','velvet-paws'),
    'section' => 'velvet_paws_blogpage_settings',
    'sanitize_callback' => 'sanitize_text_field',
  ));



    $wp_customize->add_setting('velvet_pawsblog_page_category_number_of_posts_setting',array(
    'default' => '18',
    'sanitize_callback' => 'sanitize_text_field'
  ));
  $wp_customize->add_control('velvet_pawsblog_page_category_number_of_posts_setting',array(
    'label' => __('Number of Posts','velvet-paws'),
    'section' => 'velvet_paws_blogpage_settings',
    'setting' => 'velvet_pawsblog_page_category_number_of_posts_setting',
    'type'    => 'number'
  )); 




  //-------------------------Footer Settings------------------------------


    $wp_customize->add_section( 'velvet_paws_footer', array(
        'title'    => __( 'Footer Settings', 'velvet-paws' ),
        'panel'    => 'velvet_paws_panel',
    ) );


  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'velvet_paws_footer_text', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'velvet_paws_footer_text', array(
    'label' => __( 'Footer Text', 'velvet-paws' ),
    'section' => 'velvet_paws_footer',
    'type' => 'text',
  ) );



 //-------------------404 Page-----------

  $wp_customize->add_section( 'velvet_paws_404page', array(
    'title'    => __( '404 Page Settings', 'velvet-paws' ),
    'panel'    => 'velvet_paws_panel',
    ) );


  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'velvet_paws_404page_title', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'velvet_paws_404page_title', array(
    'label' => __( 'Page Not Found Title', 'velvet-paws' ),
    'section' => 'velvet_paws_404page',
    'type' => 'text',
  ) );

  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'velvet_paws_404page_text', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'velvet_paws_404page_text', array(
    'label' => __( 'Page Not Found Text', 'velvet-paws' ),
    'section' => 'velvet_paws_404page',
    'type' => 'text',
  ) );

//------General Settings------------------------------------------

  $wp_customize->add_section( 'velvet_paws_general', array(
        'title'    => __( 'General Settings', 'velvet-paws' ),
        'panel'    => 'velvet_paws_panel',
    ) );

    $wp_customize->add_setting( 'velvet_paws_post_meta_toggle_switch_control', array(
        'default'   => true,
        'sanitize_callback' => 'sanitize_text_field', // Use a suitable sanitization function based on your needs
        'transport' => 'refresh', // or 'postMessage' for instant preview without page refresh
    ) );

    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'velvet_paws_post_meta_toggle_switch_control', array(
        'label'    => __( 'Display Time/Author', 'velvet-paws' ),
        'section'  => 'velvet_paws_general',
        'settings' => 'velvet_paws_post_meta_toggle_switch_control',
        'type'     => 'checkbox',
    ) ) );

    $wp_customize->add_setting( 'velvet_paws_post_readmore_toggle_switch_control', array(
        'default'   => true,
        'sanitize_callback' => 'sanitize_text_field', // Use a suitable sanitization function based on your needs
        'transport' => 'refresh', // or 'postMessage' for instant preview without page refresh
    ) );

    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'velvet_paws_post_readmore_toggle_switch_control', array(
        'label'    => __( 'Display Readmore Link', 'velvet-paws' ),
        'section'  => 'velvet_paws_general',
        'settings' => 'velvet_paws_post_readmore_toggle_switch_control',
        'type'     => 'checkbox',
    ) ) );



}
add_action( 'customize_register', 'velvet_paws_customize_register' );


