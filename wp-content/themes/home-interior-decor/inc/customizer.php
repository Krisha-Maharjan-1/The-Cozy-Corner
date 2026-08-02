<?php
/**
 * Home Interior Decor: Customizer
 *
 * @package Home Interior Decor
 * @subpackage home_interior_decor
 */

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function Home_Interior_Decor_Customize_register( $wp_customize ) {

	// Pro Version
    class home_interior_decor_Customize_Pro_Version extends WP_Customize_Control {
        public $type = 'pro_options';

        public function render_content() {
            echo '<span>Unlock Premium <strong>'. esc_html( $this->label ) .'</strong>? </span>';
            echo '<a href="'. esc_url($this->description) .'" target="_blank">';
                echo '<span class="dashicons dashicons-info"></span>';
                echo '<strong> '. esc_html( HOME_INTERIOR_DECOR_BUY_TEXT,'home-interior-decor' ) .'<strong></a>';
            echo '</a>';
        }
    }

    // Custom Controls
    function home_interior_decor_sanitize_custom_control( $input ) {
        return $input;
    }

	require get_parent_theme_file_path('/inc/controls/range-slider-control.php');

	require get_parent_theme_file_path('/inc/controls/icon-changer.php');
	
	// Register the custom control type.
	$wp_customize->register_control_type( 'Home_Interior_Decor_Toggle_Control' );
	
	//Register the sortable control type.
	$wp_customize->register_control_type( 'Home_Interior_Decor_Control_Sortable' );

	//add home page setting pannel
	$wp_customize->add_panel( 'home_interior_decor_panel_id', array(
	    'priority' => 10,
	    'capability' => 'edit_theme_options',
	    'theme_supports' => '',
	    'title' => __( 'Custom Home page', 'home-interior-decor' ),
	    'description' => __( 'Description of what this panel does.', 'home-interior-decor' ),
	) );
	
	//TP GENRAL OPTION
	$wp_customize->add_section('home_interior_decor_tp_general_settings',array(
        'title' => __('TP General Option', 'home-interior-decor'),
        'priority' => 1,
        'panel' => 'home_interior_decor_panel_id'
    ) );
    $wp_customize->add_setting('home_interior_decor_tp_body_layout_settings',array(
        'default' => 'Full',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
    $wp_customize->add_control('home_interior_decor_tp_body_layout_settings',array(
        'type' => 'radio',
        'label'     => __('Body Layout Setting', 'home-interior-decor'),
        'description'   => __('This option work for complete body, if you want to set the complete website in container.', 'home-interior-decor'),
        'section' => 'home_interior_decor_tp_general_settings',
        'choices' => array(
            'Full' => __('Full','home-interior-decor'),
            'Container' => __('Container','home-interior-decor'),
            'Container Fluid' => __('Container Fluid','home-interior-decor')
        ),
	) );

    // Add Settings and Controls for Post Layout
	$wp_customize->add_setting('home_interior_decor_sidebar_post_layout',array(
        'default' => 'right',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_sidebar_post_layout',array(
        'type' => 'radio',
        'label'     => __('Post Sidebar Position', 'home-interior-decor'),
        'description'   => __('This option work for blog page, blog single page, archive page and search page.', 'home-interior-decor'),
        'section' => 'home_interior_decor_tp_general_settings',
        'choices' => array(
            'full' => __('Full','home-interior-decor'),
            'left' => __('Left','home-interior-decor'),
            'right' => __('Right','home-interior-decor'),
            'three-column' => __('Three Columns','home-interior-decor'),
            'four-column' => __('Four Columns','home-interior-decor'),
            'grid' => __('Grid Layout','home-interior-decor')
        ),
	) );

	// Add Settings and Controls for post sidebar Layout
	$wp_customize->add_setting('home_interior_decor_sidebar_single_post_layout',array(
        'default' => 'right',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_sidebar_single_post_layout',array(
        'type' => 'radio',
        'label'     => __('Single Post Sidebar Position', 'home-interior-decor'),
        'description'   => __('This option work for single blog page', 'home-interior-decor'),
        'section' => 'home_interior_decor_tp_general_settings',
        'choices' => array(
            'full' => __('Full','home-interior-decor'),
            'left' => __('Left','home-interior-decor'),
            'right' => __('Right','home-interior-decor'),
        ),
	) );

	// Add Settings and Controls for Page Layout
	$wp_customize->add_setting('home_interior_decor_sidebar_page_layout',array(
        'default' => 'right',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_sidebar_page_layout',array(
        'type' => 'radio',
        'label'     => __('Page Sidebar Position', 'home-interior-decor'),
        'description'   => __('This option work for pages.', 'home-interior-decor'),
        'section' => 'home_interior_decor_tp_general_settings',
        'choices' => array(
            'full' => __('Full','home-interior-decor'),
            'left' => __('Left','home-interior-decor'),
            'right' => __('Right','home-interior-decor')
        ),
	) );
	$wp_customize->add_setting( 'home_interior_decor_sticky', array(
		'default'           => false,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_sticky', array(
		'label'       => esc_html__( 'Show Sticky Header', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_tp_general_settings',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_sticky',
	) ) );

	//tp typography option
	$home_interior_decor_font_array = array(
		''                       => 'No Fonts',
		'Abril Fatface'          => 'Abril Fatface',
		'Acme'                   => 'Acme',
		'Anton'                  => 'Anton',
		'Architects Daughter'    => 'Architects Daughter',
		'Arimo'                  => 'Arimo',
		'Arsenal'                => 'Arsenal',
		'Arvo'                   => 'Arvo',
		'Alegreya'               => 'Alegreya',
		'Alfa Slab One'          => 'Alfa Slab One',
		'Averia Serif Libre'     => 'Averia Serif Libre',
		'Bangers'                => 'Bangers',
		'Boogaloo'               => 'Boogaloo',
		'Bad Script'             => 'Bad Script',
		'Bitter'                 => 'Bitter',
		'Bree Serif'             => 'Bree Serif',
		'BenchNine'              => 'BenchNine',
		'Cabin'                  => 'Cabin',
		'Cardo'                  => 'Cardo',
		'Courgette'              => 'Courgette',
		'Cherry Swash'           => 'Cherry Swash',
		'Cormorant Garamond'     => 'Cormorant Garamond',
		'Crimson Text'           => 'Crimson Text',
		'Cuprum'                 => 'Cuprum',
		'Cookie'                 => 'Cookie',
		'Chewy'                  => 'Chewy',
		'Days One'               => 'Days One',
		'Dosis'                  => 'Dosis',
		'Droid Sans'             => 'Droid Sans',
		'Economica'              => 'Economica',
		'Fredoka One'            => 'Fredoka One',
		'Fjalla One'             => 'Fjalla One',
		'Francois One'           => 'Francois One',
		'Frank Ruhl Libre'       => 'Frank Ruhl Libre',
		'Gloria Hallelujah'      => 'Gloria Hallelujah',
		'Great Vibes'            => 'Great Vibes',
		'Handlee'                => 'Handlee',
		'Hammersmith One'        => 'Hammersmith One',
		'Inconsolata'            => 'Inconsolata',
		'Indie Flower'           => 'Indie Flower',
		'IM Fell English SC'     => 'IM Fell English SC',
		'Julius Sans One'        => 'Julius Sans One',
		'Josefin Slab'           => 'Josefin Slab',
		'Josefin Sans'           => 'Josefin Sans',
		'Kanit'                  => 'Kanit',
		'Lobster'                => 'Lobster',
		'Lato'                   => 'Lato',
		'Lora'                   => 'Lora',
		'Libre Baskerville'      => 'Libre Baskerville',
		'Lobster Two'            => 'Lobster Two',
		'Merriweather'           => 'Merriweather',
		'Monda'                  => 'Monda',
		'Montserrat'             => 'Montserrat',
		'Muli'                   => 'Muli',
		'Marck Script'           => 'Marck Script',
		'Noto Serif'             => 'Noto Serif',
		'Open Sans'              => 'Open Sans',
		'Overpass'               => 'Overpass',
		'Overpass Mono'          => 'Overpass Mono',
		'Oxygen'                 => 'Oxygen',
		'Orbitron'               => 'Orbitron',
		'Patua One'              => 'Patua One',
		'Pacifico'               => 'Pacifico',
		'Padauk'                 => 'Padauk',
		'Playball'               => 'Playball',
		'Playfair Display'       => 'Playfair Display',
		'PT Sans'                => 'PT Sans',
		'Philosopher'            => 'Philosopher',
		'Permanent Marker'       => 'Permanent Marker',
		'Poiret One'             => 'Poiret One',
		'Quicksand'              => 'Quicksand',
		'Quattrocento Sans'      => 'Quattrocento Sans',
		'Raleway'                => 'Raleway',
		'Rubik'                  => 'Rubik',
		'Rokkitt'                => 'Rokkitt',
		'Russo One'              => 'Russo One',
		'Righteous'              => 'Righteous',
		'Slabo'                  => 'Slabo',
		'Source Sans Pro'        => 'Source Sans Pro',
		'Shadows Into Light Two' => 'Shadows Into Light Two',
		'Shadows Into Light'     => 'Shadows Into Light',
		'Sacramento'             => 'Sacramento',
		'Shrikhand'              => 'Shrikhand',
		'Tangerine'              => 'Tangerine',
		'Ubuntu'                 => 'Ubuntu',
		'VT323'                  => 'VT323',
		'Varela Round'           => 'Varela Round',
		'Vampiro One'            => 'Vampiro One',
		'Vollkorn'               => 'Vollkorn',
		'Volkhov'                => 'Volkhov',
		'Yanone Kaffeesatz'      => 'Yanone Kaffeesatz'
	);

	$wp_customize->add_section('home_interior_decor_typography_option',array(
		'title'         => __('TP Typography Option', 'home-interior-decor'),
		'priority' => 1,
		'panel' => 'home_interior_decor_panel_id'
   	));

   	$wp_customize->add_setting('home_interior_decor_heading_font_family', array(
		'default'           => '',
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'home_interior_decor_sanitize_choices',
	));
	$wp_customize->add_control(	'home_interior_decor_heading_font_family', array(
		'section' => 'home_interior_decor_typography_option',
		'label'   => __('heading Fonts', 'home-interior-decor'),
		'type'    => 'select',
		'choices' => $home_interior_decor_font_array,
	));

	$wp_customize->add_setting('home_interior_decor_body_font_family', array(
		'default'           => '',
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'home_interior_decor_sanitize_choices',
	));
	$wp_customize->add_control(	'home_interior_decor_body_font_family', array(
		'section' => 'home_interior_decor_typography_option',
		'label'   => __('Body Fonts', 'home-interior-decor'),
		'type'    => 'select',
		'choices' => $home_interior_decor_font_array,
	));

	//TP Preloader Option
	$wp_customize->add_section('home_interior_decor_prelaoder_option',array(
		'title'         => __('TP Preloader Option', 'home-interior-decor'),
		'priority' => 1,
		'panel' => 'home_interior_decor_panel_id'
	) );
	$wp_customize->add_setting( 'home_interior_decor_preloader_show_hide', array(
		'default'           => false,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_preloader_show_hide', array(
		'label'       => esc_html__( 'Show / Hide Preloader Option', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_prelaoder_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_preloader_show_hide',
	) ) );
	$wp_customize->add_setting( 'home_interior_decor_tp_preloader_color1_option', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_preloader_color1_option', array(
			'label'     => __('Preloader First Ring Color', 'home-interior-decor'),
	    'description' => __('It will change the complete theme preloader ring 1 color in one click.', 'home-interior-decor'),
	    'section' => 'home_interior_decor_prelaoder_option',
	    'settings' => 'home_interior_decor_tp_preloader_color1_option',
  	)));
  	$wp_customize->add_setting( 'home_interior_decor_tp_preloader_color2_option', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_preloader_color2_option', array(
			'label'     => __('Preloader Second Ring Color', 'home-interior-decor'),
	    'description' => __('It will change the complete theme preloader ring 2 color in one click.', 'home-interior-decor'),
	    'section' => 'home_interior_decor_prelaoder_option',
	    'settings' => 'home_interior_decor_tp_preloader_color2_option',
  	)));
  	$wp_customize->add_setting( 'home_interior_decor_tp_preloader_bg_color_option', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_preloader_bg_color_option', array(
			'label'     => __('Preloader Background Color', 'home-interior-decor'),
	    'description' => __('It will change the complete theme preloader bg color in one click.', 'home-interior-decor'),
	    'section' => 'home_interior_decor_prelaoder_option',
	    'settings' => 'home_interior_decor_tp_preloader_bg_color_option',
  	)));

  	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_preloader_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_preloader_pro_version_logo', array(
        'section'     => 'home_interior_decor_prelaoder_option',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	//TP Color Option
	$wp_customize->add_section('home_interior_decor_color_option',array(
     'title'         => __('TP Color Option', 'home-interior-decor'),
     'priority' => 1,
     'panel' => 'home_interior_decor_panel_id'
    ) );
    
	$wp_customize->add_setting( 'home_interior_decor_tp_color_option_first', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_color_option_first', array(
			'label'     => __('Theme First Color', 'home-interior-decor'),
	    'description' => __('It will change the complete theme color in one click.', 'home-interior-decor'),
	    'section' => 'home_interior_decor_color_option',
	    'settings' => 'home_interior_decor_tp_color_option_first',
  	)));
  	
  	$wp_customize->add_setting( 'home_interior_decor_tp_color_option_second', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_color_option_second', array(
			'label'     => __('Theme Second Color', 'home-interior-decor'),
	    'description' => __('It will change the complete theme color in one click.', 'home-interior-decor'),
	    'section' => 'home_interior_decor_color_option',
	    'settings' => 'home_interior_decor_tp_color_option_second',
  	)));

	//TP Blog Option
	$wp_customize->add_section('home_interior_decor_blog_option',array(
        'title' => __('TP Blog Option', 'home-interior-decor'),
        'priority' => 1,
        'panel' => 'home_interior_decor_panel_id'
    ) );

    $wp_customize->add_setting('home_interior_decor_edit_blog_page_title',array(
		'default'=> __('Home','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_edit_blog_page_title',array(
		'label'	=> __('Change Blog Page Title','home-interior-decor'),
		'section'=> 'home_interior_decor_blog_option',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_edit_blog_page_description',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_edit_blog_page_description',array(
		'label'	=> __('Add Blog Page Description','home-interior-decor'),
		'section'=> 'home_interior_decor_blog_option',
		'type'=> 'text'
	));

	/** Meta Order */
    $wp_customize->add_setting('blog_meta_order', array(
        'default' => array('date', 'author', 'comment','category', 'time'),
        'sanitize_callback' => 'home_interior_decor_sanitize_sortable',
    ));
    $wp_customize->add_control(new Home_Interior_Decor_Control_Sortable($wp_customize, 'blog_meta_order', array(
    	'label' => esc_html__('Meta Order', 'home-interior-decor'),
        'description' => __('Drag & Drop post items to re-arrange the order and also hide and show items as per the need by clicking on the eye icon.', 'home-interior-decor') ,
        'section' => 'home_interior_decor_blog_option',
        'choices' => array(
            'date' => __('date', 'home-interior-decor') ,
            'author' => __('author', 'home-interior-decor') ,
            'comment' => __('comment', 'home-interior-decor') ,
            'category' => __('category', 'home-interior-decor') ,
            'time' => __('time', 'home-interior-decor') ,
        ) ,
    )));
    $wp_customize->add_setting( 'home_interior_decor_excerpt_count', array(
		'default'              => 35,
		'type'                 => 'theme_mod',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'home_interior_decor_sanitize_number_range',
		'sanitize_js_callback' => 'absint',
	) );
	$wp_customize->add_control( 'home_interior_decor_excerpt_count', array(
		'label'       => esc_html__( 'Edit Excerpt Limit','home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 50,
		),
	) );

	$wp_customize->add_setting('home_interior_decor_show_first_caps',array(
        'default' => false,
        'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
    ));
	$wp_customize->add_control( 'home_interior_decor_show_first_caps',array(
		'label' => esc_html__('First Cap (First Capital Letter)', 'home-interior-decor'),
		'type' => 'checkbox',
		'section' => 'home_interior_decor_blog_option',
	));

    $wp_customize->add_setting('home_interior_decor_read_more_text',array(
		'default'=> __('Read More','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_read_more_text',array(
		'label'	=> __('Edit Button Text','home-interior-decor'),
		'section'=> 'home_interior_decor_blog_option',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_post_image_round', array(
	  'default' => '0',
      'sanitize_callback' => 'home_interior_decor_sanitize_number_range',
	));
	$wp_customize->add_control(new Home_Interior_Decor_Range_Slider($wp_customize, 'home_interior_decor_post_image_round', array(
       'section' => 'home_interior_decor_blog_option',
      'label' => esc_html__('Edit Post Image Border Radius', 'home-interior-decor'),
      'input_attrs' => array(
        'min' => 0,
        'max' => 180,
        'step' => 1
    )
	)));

	$wp_customize->add_setting('home_interior_decor_post_image_width', array(
	  'default' => '',
      'sanitize_callback' => 'home_interior_decor_sanitize_number_range',
	));
	$wp_customize->add_control(new Home_Interior_Decor_Range_Slider($wp_customize, 'home_interior_decor_post_image_width', array(
       'section' => 'home_interior_decor_blog_option',
      'label' => esc_html__('Edit Post Image Width', 'home-interior-decor'),
      'input_attrs' => array(
        'min' => 0,
        'max' => 367,
        'step' => 1
    )
	)));

	$wp_customize->add_setting('home_interior_decor_post_image_length', array(
	  'default' => '',
      'sanitize_callback' => 'home_interior_decor_sanitize_number_range',
	));
	$wp_customize->add_control(new Home_Interior_Decor_Range_Slider($wp_customize, 'home_interior_decor_post_image_length', array(
       'section' => 'home_interior_decor_blog_option',
      'label' => esc_html__('Edit Post Image height', 'home-interior-decor'),
      'input_attrs' => array(
        'min' => 0,
        'max' => 900,
        'step' => 1
    )
	)));
	
	$wp_customize->add_setting( 'home_interior_decor_remove_read_button', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_remove_read_button', array(
		'label'       => esc_html__( 'Show / Hide Read More Button', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_remove_read_button',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_remove_tags', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_remove_tags', array(
		'label'       => esc_html__( 'Show / Hide Tags Option', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_remove_tags',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_remove_category', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_remove_category', array(
		'label'       => esc_html__( 'Show / Hide Category Option', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_remove_category',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_remove_comment', array(
	 'default'           => true,
	 'transport'         => 'refresh',
	 'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
 	) );

	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_remove_comment', array(
	 'label'       => esc_html__( 'Show / Hide Comment Form', 'home-interior-decor' ),
	 'section'     => 'home_interior_decor_blog_option',
	 'type'        => 'toggle',
	 'settings'    => 'home_interior_decor_remove_comment',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_remove_related_post', array(
	 'default'           => true,
	 'transport'         => 'refresh',
	 'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
 	) );

	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_remove_related_post', array(
	 'label'       => esc_html__( 'Show / Hide Related Post', 'home-interior-decor' ),
	 'section'     => 'home_interior_decor_blog_option',
	 'type'        => 'toggle',
	 'settings'    => 'home_interior_decor_remove_related_post',
	) ) );
	$wp_customize->add_setting('home_interior_decor_related_post_heading',array(
		'default'=> __('Related Posts','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_related_post_heading',array(
		'label'	=> __('Edit Section Title','home-interior-decor'),
		'section'=> 'home_interior_decor_blog_option',
		'type'=> 'text'
	));
	$wp_customize->add_setting( 'home_interior_decor_related_post_per_page', array(
		'default'              => 3,
		'type'                 => 'theme_mod',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'home_interior_decor_sanitize_number_range',
		'sanitize_js_callback' => 'absint',
	) );
	$wp_customize->add_control( 'home_interior_decor_related_post_per_page', array(
		'label'       => esc_html__( 'Related Post Per Page','home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 3,
			'max'              => 9,
		),
	) );
	$wp_customize->add_setting( 'home_interior_decor_related_post_per_columns', array(
		'default'              => 3,
		'type'                 => 'theme_mod',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'home_interior_decor_sanitize_number_range',
		'sanitize_js_callback' => 'absint',
	) );
	$wp_customize->add_control( 'home_interior_decor_related_post_per_columns', array(
		'label'       => esc_html__( 'Related Post Per Row','home-interior-decor' ),
		'section'     => 'home_interior_decor_blog_option',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 4,
		),
	) );
	$wp_customize->add_setting('home_interior_decor_post_layout',array(
        'default' => 'image-content',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_post_layout',array(
        'type' => 'radio',
        'label'     => __('Post Layout', 'home-interior-decor'),
        'section' => 'home_interior_decor_blog_option',
        'choices' => array(
            'image-content' => __('Media-Content','home-interior-decor'),
            'content-image' => __('Content-Media','home-interior-decor'),
        ),
	) );

	//TP Single Blog Option
	$wp_customize->add_section('home_interior_decor_single_blog_option',array(
        'title' => __('Single Post Option', 'home-interior-decor'),
        'priority' => 1,
        'panel' => 'home_interior_decor_panel_id'
    ) );

    /** Meta Order */
    $wp_customize->add_setting('home_interior_decor_single_blog_meta_order', array(
        'default' => array('date', 'author', 'comment','category', 'time'),
        'sanitize_callback' => 'home_interior_decor_sanitize_sortable',
    ));
    $wp_customize->add_control(new home_interior_decor_Control_Sortable($wp_customize, 'home_interior_decor_single_blog_meta_order', array(
    	'label' => esc_html__('Meta Order', 'home-interior-decor'),
        'description' => __('Drag & Drop post items to re-arrange the order and also hide and show items as per the need by clicking on the eye icon.', 'home-interior-decor') ,
        'section' => 'home_interior_decor_single_blog_option',
        'choices' => array(
            'date' => __('date', 'home-interior-decor') ,
            'author' => __('author', 'home-interior-decor') ,
            'comment' => __('comment', 'home-interior-decor') ,
            'category' => __('category', 'home-interior-decor') ,
            'time' => __('time', 'home-interior-decor') ,
        ) ,
    )));

    $wp_customize->add_setting('home_interior_decor_single_post_date_icon',array(
		'default'	=> 'far fa-calendar-alt',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new home_interior_decor_Icon_Changer(
       $wp_customize,'home_interior_decor_single_post_date_icon',array(
		'label'	=> __('Change Date Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_single_blog_option',
		'type'		=> 'home-interior-decor-icon'
	)));

	$wp_customize->add_setting('home_interior_decor_single_post_author_icon',array(
		'default'	=> 'fas fa-user',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new home_interior_decor_Icon_Changer(
       $wp_customize,'home_interior_decor_single_post_author_icon',array(
		'label'	=> __('Change Author Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_single_blog_option',
		'type'		=> 'home-interior-decor-icon'
	)));

	$wp_customize->add_setting('home_interior_decor_single_post_comment_icon',array(
		'default'	=> 'fas fa-comments',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new home_interior_decor_Icon_Changer(
       $wp_customize,'home_interior_decor_single_post_comment_icon',array(
		'label'	=> __('Change Comment Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_single_blog_option',
		'type'		=> 'home-interior-decor-icon'
	)));

	$wp_customize->add_setting('home_interior_decor_single_post_category_icon',array(
		'default'	=> 'fas fa-list',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new home_interior_decor_Icon_Changer(
       $wp_customize,'home_interior_decor_single_post_category_icon',array(
		'label'	=> __('Change Category Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_single_blog_option',
		'type'		=> 'home-interior-decor-icon'
	)));

	$wp_customize->add_setting('home_interior_decor_single_post_time_icon',array(
		'default'	=> 'fas fa-clock',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new home_interior_decor_Icon_Changer(
       $wp_customize,'home_interior_decor_single_post_time_icon',array(
		'label'	=> __('Change Time Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_single_blog_option',
		'type'		=> 'home-interior-decor-icon'
	)));

	//MENU TYPOGRAPHY
	$wp_customize->add_section( 'home_interior_decor_menu_typography', array(
    	'title'      => __( 'Menu Typography', 'home-interior-decor' ),
    	'priority' => 2,
		'panel' => 'home_interior_decor_panel_id'
	) );

	$wp_customize->add_setting('home_interior_decor_menu_font_weight',array(
        'default' => '',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_menu_font_weight',array(
     'type' => 'radio',
     'label'     => __('Font Weight', 'home-interior-decor'),
     'section' => 'home_interior_decor_menu_typography',
     'type' => 'select',
     'choices' => array(
         '100' => __('100','home-interior-decor'),
         '200' => __('200','home-interior-decor'),
         '300' => __('300','home-interior-decor'),
         '400' => __('400','home-interior-decor'),
         '500' => __('500','home-interior-decor'),
         '600' => __('600','home-interior-decor'),
         '700' => __('700','home-interior-decor'),
         '800' => __('800','home-interior-decor'),
         '900' => __('900','home-interior-decor')
     ),
	) );

	$wp_customize->add_setting('home_interior_decor_menu_text_tranform',array(
		'default' => '',
		'sanitize_callback' => 'home_interior_decor_sanitize_choices'
 	));
 	$wp_customize->add_control('home_interior_decor_menu_text_tranform',array(
		'type' => 'select',
		'label' => __('Menu Text Transform','home-interior-decor'),
		'section' => 'home_interior_decor_menu_typography',
		'choices' => array(
		   'Uppercase' => __('Uppercase','home-interior-decor'),
		   'Lowercase' => __('Lowercase','home-interior-decor'),
		   'Capitalize' => __('Capitalize','home-interior-decor'),
		),
	) );

	$wp_customize->add_setting('home_interior_decor_menus_item_style',array(
		'default' => '',
		'transport' => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_menus_item_style',array(
		'type' => 'select',
		'section' => 'home_interior_decor_menu_typography',
		'label' => __('Menu Hover Effect','home-interior-decor'),
		'choices' => array(
			'None' => __('None','home-interior-decor'),
			'Zoom In' => __('Zoom In','home-interior-decor'),
		),
	) );

	$wp_customize->add_setting('home_interior_decor_menu_font_size', array(
	  'default' => '',
      'sanitize_callback' => 'home_interior_decor_sanitize_number_range',
	));
	$wp_customize->add_control(new Home_Interior_Decor_Range_Slider($wp_customize, 'home_interior_decor_menu_font_size', array(
        'section' => 'home_interior_decor_menu_typography',
        'label' => esc_html__('Font Size', 'home-interior-decor'),
        'input_attrs' => array(
          'min' => 0,
          'max' => 20,
          'step' => 1
    )
	)));

	$wp_customize->add_setting( 'home_interior_decor_menu_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_menu_color', array(
			'label'     => __('Change Menu Color', 'home-interior-decor'),
	    'section' => 'home_interior_decor_menu_typography',
	    'settings' => 'home_interior_decor_menu_color',
  	)));

  	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_menu_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_menu_pro_version_logo', array(
        'section'     => 'home_interior_decor_menu_typography',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	// Top Bar
	$wp_customize->add_section( 'home_interior_decor_topbar', array(
    	'title'      => __( 'Contact Details', 'home-interior-decor' ),
    	'priority' => 2,
    	'description' => __( 'Add your contact details', 'home-interior-decor' ),
		'panel' => 'home_interior_decor_panel_id'
	) );

	$wp_customize->add_setting( 'home_interior_decor_top_header', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_top_header', array(
		'label'       => esc_html__( 'Show / Hide Topbar', 'home-interior-decor' ),
		'priority' => 1,
		'section'     => 'home_interior_decor_topbar',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_top_header',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_currency_switcher', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_currency_switcher', array(
		'label'       => esc_html__( 'Show / Hide Currency Switcher', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_topbar',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_currency_switcher',
	) ) );

	$wp_customize->add_setting('home_interior_decor_topbar_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_topbar_text',array(
		'label'	=> __('Add Top Welcome Text','home-interior-decor'),
		'section'=> 'home_interior_decor_topbar',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_delivery_text',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_delivery_text',array(
		'label'	=> __('Add Order Delivery Text','home-interior-decor'),
		'section'=> 'home_interior_decor_topbar',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_order_return_text',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_order_return_text',array(
		'label'	=> __('Add Order Return Text','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'text'
	));
	
	$wp_customize->add_setting('home_interior_decor_order_return_link',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_order_return_link',array(
		'label'	=> __('Add Order Return Link','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_support_option', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('home_interior_decor_support_option', array(
        'label' => __('Add Support Page URL', 'home-interior-decor'),
        'section' => 'home_interior_decor_topbar',
        'type' => 'url',
    ));

    $wp_customize->add_setting('home_interior_decor_category_text',array(
		'default' => 'SHOP CATEGORIES',
		'sanitize_callback' => 'sanitize_text_field',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'home_interior_decor_category_text', array(
	   'settings' => 'home_interior_decor_category_text',
	   'section'   => 'home_interior_decor_topbar',
	   'label' => __('Add Category Text', 'home-interior-decor'),
	   'type'      => 'text'
	));

	$wp_customize->add_setting('home_interior_decor_product_category_number',array(
		'default' => '',
		'sanitize_callback' => 'home_interior_decor_sanitize_number_absint',
		'capability' => 'edit_theme_options',
	));
	$wp_customize->add_control( 'home_interior_decor_product_category_number', array(
	   'settings' => 'home_interior_decor_product_category_number',
	   'section'   => 'home_interior_decor_topbar',
	   'label' => __('Add Category Limit', 'home-interior-decor'),
	   'type'      => 'number'
	));

	$wp_customize->add_setting('home_interior_decor_help_center_text',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_help_center_text',array(
		'label'	=> __('Add Help Center Text','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'text'
	));
	$wp_customize->add_setting('home_interior_decor_help_center_link',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_help_center_link',array(
		'label'	=> __('Add Help Center Page Link','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_order_tracking_text',array(
		'default'	=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_order_tracking_text',array(
		'label'	=> __('Add Order Tracking Text','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'text'
	));
	
	$wp_customize->add_setting('home_interior_decor_order_tracking_link',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_order_tracking_link',array(
		'label'	=> __('Add Order Tracking Link','home-interior-decor'),
		'section'	=> 'home_interior_decor_topbar',
		'type'		=> 'url'
	));

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_header_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_header_pro_version_logo', array(
        'section'     => 'home_interior_decor_topbar',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	// Social Link
	$wp_customize->add_section( 'home_interior_decor_social_media', array(
    	'title'      => __( 'Social Media Links', 'home-interior-decor' ),
    	'description' => __( 'Add your Social Links', 'home-interior-decor' ),
		'panel' => 'home_interior_decor_panel_id',
      'priority' => 2,
	) );

	$wp_customize->add_setting( 'home_interior_decor_facebook_new_tab', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_facebook_new_tab', array(
		'label'       => esc_html__( 'Open in new tab', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_social_media',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_facebook_new_tab',
	) ) );

	$wp_customize->add_setting('home_interior_decor_facebook_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_facebook_url',array(
		'label'	=> __('Facebook Link','home-interior-decor'),
		'section'=> 'home_interior_decor_social_media',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_facebook_icon',array(
		'default'	=> 'fab fa-facebook',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
        $wp_customize,'home_interior_decor_facebook_icon',array(
		'label'	=> __('Facebook Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_social_media',
		'type'		=> 'icon'
	)));
	
	$wp_customize->add_setting( 'home_interior_decor_header_ins_new_tab', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_header_ins_new_tab', array(
		'label'       => esc_html__( 'Open in new tab', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_social_media',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_header_ins_new_tab',
	) ) );

	$wp_customize->add_setting('home_interior_decor_instagram_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_instagram_url',array(
		'label'	=> __('Instagram Link','home-interior-decor'),
		'section'=> 'home_interior_decor_social_media',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_instagram_icon',array(
		'default'	=> 'fab fa-instagram',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
        $wp_customize,'home_interior_decor_instagram_icon',array(
		'label'	=> __('Instagram Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_social_media',
		'type'		=> 'icon'
	)));
	
	$wp_customize->add_setting( 'home_interior_decor_linkedin_new_tab', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_linkedin_new_tab', array(
		'label'       => esc_html__( 'Open in new tab', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_social_media',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_linkedin_new_tab',
	) ) );

	$wp_customize->add_setting('home_interior_decor_linkedin_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_linkedin_url',array(
		'label'	=> __('Linkedin Link','home-interior-decor'),
		'section'=> 'home_interior_decor_social_media',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_linkedin_icon',array(
		'default'	=> 'fab fa-linkedin',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
        $wp_customize,'home_interior_decor_linkedin_icon',array(
		'label'	=> __('Linkedin Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_social_media',
		'type'		=> 'icon'
	)));

	
	$wp_customize->add_setting( 'home_interior_decor_header_twt_new_tab', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_header_twt_new_tab', array(
		'label'       => esc_html__( 'Open in new tab', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_social_media',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_header_twt_new_tab',
	) ) );

	$wp_customize->add_setting('home_interior_decor_twitter_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_twitter_url',array(
		'label'	=> __('Twitter Link','home-interior-decor'),
		'section'=> 'home_interior_decor_social_media',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_twitter_icon',array(
		'default'	=> 'fab fa-twitter',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
        $wp_customize,'home_interior_decor_twitter_icon',array(
		'label'	=> __('Twitter Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_social_media',
		'type'		=> 'icon'
	)));

	$wp_customize->add_setting( 'home_interior_decor_youtube_new_tab', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_youtube_new_tab', array(
		'label'       => esc_html__( 'Open in new tab', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_social_media',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_youtube_new_tab',
	) ) );

	$wp_customize->add_setting('home_interior_decor_youtube_url',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_youtube_url',array(
		'label'	=> __('Youtube Link','home-interior-decor'),
		'section'=> 'home_interior_decor_social_media',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_youtube_icon',array(
		'default'	=> 'fab fa-youtube',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
        $wp_customize,'home_interior_decor_youtube_icon',array(
		'label'	=> __('Youtube Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_social_media',
		'type'		=> 'icon'
	)));

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_social_media_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_social_media_pro_version_logo', array(
        'section'     => 'home_interior_decor_social_media',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	//home page slider
	$wp_customize->add_section( 'home_interior_decor_slider_section' , array(
    	'title'      => __( 'Slider Section', 'home-interior-decor' ),
    	'priority' => 3,
		'panel' => 'home_interior_decor_panel_id'
	) );

	$wp_customize->add_setting( 'home_interior_decor_slider_arrows', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_slider_arrows', array(
		'label'       => esc_html__( 'Show / Hide slider', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_slider_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_slider_arrows',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_show_slider_title', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new home_interior_decor_Toggle_Control( $wp_customize, 'home_interior_decor_show_slider_title', array(
		'label'       => esc_html__( 'Show / Hide Slider Heading', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_slider_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_show_slider_title',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_show_slider_content', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new home_interior_decor_Toggle_Control( $wp_customize, 'home_interior_decor_show_slider_content', array(
		'label'       => esc_html__( 'Show / Hide Slider Content', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_slider_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_show_slider_content',
	) ) );

	$wp_customize->add_setting('home_interior_decor_slider_short_heading',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_slider_short_heading',array(
		'label'	=> __('Add short Heading','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	for ( $home_interior_decor_count = 1; $home_interior_decor_count <= 4; $home_interior_decor_count++ ) {

	// Add color scheme setting and control.
	$wp_customize->add_setting( 'home_interior_decor_slider_page' . $home_interior_decor_count, array(
		'default'           => '',
		'sanitize_callback' => 'home_interior_decor_sanitize_dropdown_pages'
	) );

	$wp_customize->add_control( 'home_interior_decor_slider_page' . $home_interior_decor_count, array(
		'label'    => __( 'Select Slide Image Page', 'home-interior-decor' ),
		'section'  => 'home_interior_decor_slider_section',
		'type'     => 'dropdown-pages'
	) );
	}
	
	$wp_customize->add_setting('home_interior_decor_btn_text1',array(
		'default'=>__( 'EXPLORE MORE', 'home-interior-decor' ), 
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_btn_text1',array(
		'label'	=> esc_html__('Change Slider Button Text','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_btn_link1',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_btn_link1',array(
		'label'	=> esc_html__('Add Slider Button url','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'url'
	));

	$wp_customize->add_setting( 'home_interior_decor_slider_opacity_setting', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new home_interior_decor_Toggle_Control( $wp_customize, 'home_interior_decor_slider_opacity_setting', array(
		'label'       => esc_html__( 'Show / Hide Image Opacity', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_slider_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_slider_opacity_setting',
	) ) );

    $wp_customize->add_setting( 'home_interior_decor_image_opacity_color', array(
        'default' => '',
        'sanitize_callback' => 'sanitize_hex_color'
    ));
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_image_opacity_color', array(
        'label' => __('Slider Image Opacity Color', 'home-interior-decor'),
        'section' => 'home_interior_decor_slider_section',
        'settings' => 'home_interior_decor_image_opacity_color',
    )));

    $wp_customize->add_setting('home_interior_decor_slider_opacity',array(
        'default'=> '0.5',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
    ));
    $wp_customize->add_control('home_interior_decor_slider_opacity',array(
        'type' => 'select',
        'label' => esc_html__('Slider Image Opacity','home-interior-decor'),
        'choices' => array(
            '0'   => '0',
            '0.1' => '0.1',
            '0.2' => '0.2',
            '0.3' => '0.3',
            '0.4' => '0.4',
            '0.5' => '0.5',
            '0.6' => '0.6',
            '0.7' => '0.7',
            '0.8' => '0.8',
            '0.9' => '0.9',
            '1'   => '1',
        ),
        'section'=> 'home_interior_decor_slider_section',
    ));

    //Slider excerpt
	$wp_customize->add_setting( 'home_interior_decor_slider_excerpt_length', array(
		'default'              => 20,
		'sanitize_callback'	=> 'absint',
	) );
	$wp_customize->add_control( 'home_interior_decor_slider_excerpt_length', array(
		'label'       => esc_html__( 'Slider Content length','home-interior-decor' ),
		'section'     => 'home_interior_decor_slider_section',
		'type'        => 'number',
		'settings'    => 'home_interior_decor_slider_excerpt_length',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 100,
		),
	) );

	// banner1
	$wp_customize->add_setting('home_interior_decor_discount_sale_img1',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'home_interior_decor_discount_sale_img1',array(
	    'label' => __('Select Left Banner Image','home-interior-decor'),
	     'section' => 'home_interior_decor_slider_section'
	)));

	$wp_customize->add_setting('home_interior_decor_product_sale_discount_title1',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_product_sale_discount_title1',array(
		'label'	=> __('Add Products Title for Left Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_product_btn_text1',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_product_btn_text1',array(
		'label'	=> esc_html__('Add Product Button Text for Left Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_product_btn_link1',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_product_btn_link1',array(
		'label'	=> esc_html__('Add Product Button link for Left Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'url'
	));

	$wp_customize->add_setting('home_interior_decor_product_sale_discount',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_product_sale_discount',array(
		'label'	=> __('Add Product Discount for Left Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	// banner 2
	$wp_customize->add_setting('home_interior_decor_discount_sale_img2',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'home_interior_decor_discount_sale_img2',array(
	    'label' => __('Select Right Banner Image','home-interior-decor'),
	     'section' => 'home_interior_decor_slider_section'
	)));

	$wp_customize->add_setting('home_interior_decor_product_sale_discount_title2',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_product_sale_discount_title2',array(
		'label'	=> __('Add Products Title for Right Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_topproduct_title2',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_topproduct_title2',array(
		'label'	=> __('Add Products Content for Right Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_product_btn_text2',array(
		'default'=> '',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_product_btn_text2',array(
		'label'	=> esc_html__('Add Product Button Text for Right Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'text'
	));

	$wp_customize->add_setting('home_interior_decor_product_btn_link2',array(
		'default'=> '',
		'sanitize_callback'	=> 'esc_url_raw'
	));
	$wp_customize->add_control('home_interior_decor_product_btn_link2',array(
		'label'	=> esc_html__('Add Product Button link for Right Banner','home-interior-decor'),
		'section'=> 'home_interior_decor_slider_section',
		'type'=> 'url'
	));

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_slider_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_slider_pro_version_logo', array(
        'section'     => 'home_interior_decor_slider_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	// Product Section
	$wp_customize->add_section('home_interior_decor_product_section', array(
	    'title' => __('Our Category Section', 'home-interior-decor'),
	    'panel' => 'home_interior_decor_panel_id',
	    'priority' => 3
	));

	$wp_customize->add_setting( 'home_interior_decor_show_hide_product_section', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_show_hide_product_section', array(
		'label'       => esc_html__( 'Show / Hide Product Section', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_product_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_show_hide_product_section',
	) ) );

	$wp_customize->add_setting('home_interior_decor_product_heading', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_text_field'
	));

	$wp_customize->add_control('home_interior_decor_product_heading', array(
	    'label' => __('Add Heading', 'home-interior-decor'),
	    'section' => 'home_interior_decor_product_section',
	    'type' => 'text'
	));

	// Number of Categories Setting
	$wp_customize->add_setting('home_interior_decor_num_of_categories', array(
	    'default' => '',
	    'sanitize_callback' => 'absint'
	));
	$wp_customize->add_control('home_interior_decor_num_of_categories', array(
	    'label' => __('Number of Categories to Display', 'home-interior-decor'),
	    'section' => 'home_interior_decor_product_section',
	    'type' => 'number'
	));

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_about_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_about_pro_version_logo', array(
        'section'     => 'home_interior_decor_product_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	//footer
	$wp_customize->add_section('home_interior_decor_footer_section',array(
		'title'	=> __('Footer Widget Settings','home-interior-decor'),
		'panel' => 'home_interior_decor_panel_id',
		'priority' => 4,
	));

	// footer columns
	$wp_customize->add_setting('home_interior_decor_footer_columns',array(
		'default'	=> 4,
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_footer_columns',array(
		'label'	=> __('Footer Widget Columns','home-interior-decor'),
		'section'	=> 'home_interior_decor_footer_section',
		'setting'	=> 'home_interior_decor_footer_columns',
		'type'	=> 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 1,
			'max'              => 4,
		),
	));
	$wp_customize->add_setting( 'home_interior_decor_tp_footer_bg_color_option', array(
		'default' => '#151515',
		'sanitize_callback' => 'sanitize_hex_color'
	));
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_tp_footer_bg_color_option', array(
		'label'     => __('Footer Widget Background Color', 'home-interior-decor'),
		'description' => __('It will change the complete footer widget backgorund color.', 'home-interior-decor'),
		'section' => 'home_interior_decor_footer_section',
		'settings' => 'home_interior_decor_tp_footer_bg_color_option',
	)));

	$wp_customize->add_setting('home_interior_decor_footer_widget_image',array(
		'default'	=> '',
		'sanitize_callback'	=> 'esc_url_raw',
	));
	$wp_customize->add_control( new WP_Customize_Image_Control($wp_customize,'home_interior_decor_footer_widget_image',array(
       'label' => __('Footer Widget Background Image','home-interior-decor'),
       'section' => 'home_interior_decor_footer_section'
	)));

	//footer widget title font size
	$wp_customize->add_setting('home_interior_decor_footer_widget_title_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_footer_widget_title_font_size',array(
		'label'	=> __('Change Footer Widget Title Font Size in PX','home-interior-decor'),
		'section'	=> 'home_interior_decor_footer_section',
	    'setting'	=> 'home_interior_decor_footer_widget_title_font_size',
		'type'	=> 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 50,
		),
	));

	$wp_customize->add_setting( 'home_interior_decor_footer_widget_title_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_footer_widget_title_color', array(
			'label'     => __('Change Footer Widget Title Color', 'home-interior-decor'),
	    'section' => 'home_interior_decor_footer_section',
	    'settings' => 'home_interior_decor_footer_widget_title_color',
  	)));

  	$wp_customize->add_setting('home_interior_decor_footer_widget_title_font_weight',array(
        'default' => '',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_footer_widget_title_font_weight',array(
     'type' => 'radio',
     'label'     => __('Change Footer Widget Title Font Weight', 'home-interior-decor'),
     'section' => 'home_interior_decor_footer_section',
     'type' => 'select',
     'choices' => array(
         '100' => __('100','home-interior-decor'),
         '200' => __('200','home-interior-decor'),
         '300' => __('300','home-interior-decor'),
         '400' => __('400','home-interior-decor'),
         '500' => __('500','home-interior-decor'),
         '600' => __('600','home-interior-decor'),
         '700' => __('700','home-interior-decor'),
         '800' => __('800','home-interior-decor'),
         '900' => __('900','home-interior-decor')
     ),
	) );

	$wp_customize->add_setting('home_interior_decor_footer_widget_title_text_tranform',array(
		'default' => '',
		'sanitize_callback' => 'home_interior_decor_sanitize_choices'
 	));
 	$wp_customize->add_control('home_interior_decor_footer_widget_title_text_tranform',array(
		'type' => 'select',
		'label' => __('Change Footer Widget Title Letter Case','home-interior-decor'),
		'section' => 'home_interior_decor_footer_section',
		'choices' => array(
		   'Uppercase' => __('Uppercase','home-interior-decor'),
		   'Lowercase' => __('Lowercase','home-interior-decor'),
		   'Capitalize' => __('Capitalize','home-interior-decor'),
		),
	) );

	// Add Settings and Controls for position
	$wp_customize->add_setting('home_interior_decor_footer_widget_title_position',array(
        'default' => '',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_footer_widget_title_position',array(
        'type' => 'radio',
        'label'     => __('Change Footer Widget Position', 'home-interior-decor'),
        'description'   => __('This option work for Footer Widget', 'home-interior-decor'),
        'section' => 'home_interior_decor_footer_section',
        'choices' => array(
            'Right' => __('Right','home-interior-decor'),
            'Left' => __('Left','home-interior-decor'),
            'Center' => __('Center','home-interior-decor')
        ),
	) );
  	
	$wp_customize->add_setting( 'home_interior_decor_return_to_header', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_return_to_header', array(
		'label'       => esc_html__( 'Show / Hide Return to header', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_footer_section',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_return_to_header',
	) ) );

	$wp_customize->add_setting('home_interior_decor_return_icon',array(
		'default'	=> 'fas fa-arrow-up',
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control(new Home_Interior_Decor_Icon_Changer(
       $wp_customize,'home_interior_decor_return_icon',array(
		'label'	=> __('Return to header Icon','home-interior-decor'),
		'transport' => 'refresh',
		'section'	=> 'home_interior_decor_footer_section',
		'type'		=> 'icon'
	)));

	// Add Settings and Controls for Scroll top
	$wp_customize->add_setting('home_interior_decor_scroll_top_position',array(
        'default' => 'Right',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_scroll_top_position',array(
        'type' => 'radio',
        'label'     => __('Scroll to top Position', 'home-interior-decor'),
        'description'   => __('This option work for scroll to top', 'home-interior-decor'),
        'section' => 'home_interior_decor_footer_section',
        'choices' => array(
            'Right' => __('Right','home-interior-decor'),
            'Left' => __('Left','home-interior-decor'),
            'Center' => __('Center','home-interior-decor')
        ),
	) );

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_footer_widget_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_footer_widget_pro_version_logo', array(
        'section'     => 'home_interior_decor_footer_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	//footer
	$wp_customize->add_section('home_interior_decor_footer_copyright_section',array(
		'title'	=> __('Footer Copyright Settings','home-interior-decor'),
		'description'	=> __('Add copyright text.','home-interior-decor'),
		'panel' => 'home_interior_decor_panel_id',
		'priority' => 4,
	));

	$wp_customize->add_setting('home_interior_decor_footer_text',array(
		'default'	=>  __('Home Interior WordPress Theme','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_footer_text',array(
		'label'	=> __('Copyright Text','home-interior-decor'),
		'section'	=> 'home_interior_decor_footer_copyright_section',
		'type'		=> 'text'
	));

	//footer widget title font size
	$wp_customize->add_setting('home_interior_decor_footer_copyright_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_footer_copyright_font_size',array(
		'label'	=> __('Change Footer Copyright Font Size in PX','home-interior-decor'),
		'section'	=> 'home_interior_decor_footer_copyright_section',
	    'setting'	=> 'home_interior_decor_footer_copyright_font_size',
		'type'	=> 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 50,
		),
	));

	$wp_customize->add_setting('home_interior_decor_footer_copyright_title_font_weight',array(
        'default' => '',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_footer_copyright_title_font_weight',array(
     'type' => 'radio',
     'label'     => __('Change Footer Copyright Text Font Weight', 'home-interior-decor'),
     'section' => 'home_interior_decor_footer_copyright_section',
     'type' => 'select',
     'choices' => array(
         '100' => __('100','home-interior-decor'),
         '200' => __('200','home-interior-decor'),
         '300' => __('300','home-interior-decor'),
         '400' => __('400','home-interior-decor'),
         '500' => __('500','home-interior-decor'),
         '600' => __('600','home-interior-decor'),
         '700' => __('700','home-interior-decor'),
         '800' => __('800','home-interior-decor'),
         '900' => __('900','home-interior-decor')
     ),
	) );

	$wp_customize->add_setting( 'home_interior_decor_footer_copyright_text_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_footer_copyright_text_color', array(
			'label'     => __('Change Footer Copyright Text Color', 'home-interior-decor'),
	    'section' => 'home_interior_decor_footer_copyright_section',
	    'settings' => 'home_interior_decor_footer_copyright_text_color',
  	)));

  	$wp_customize->add_setting('home_interior_decor_footer_copyright_top_bottom_padding',array(
		'default'	=> '',
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_footer_copyright_top_bottom_padding',array(
		'label'	=> __('Change Footer Copyright Padding in PX','home-interior-decor'),
		'section'	=> 'home_interior_decor_footer_copyright_section',
	    'setting'	=> 'home_interior_decor_footer_copyright_top_bottom_padding',
		'type'	=> 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 50,
		),
	));

	// Add Settings and Controls for Scroll top
	$wp_customize->add_setting('home_interior_decor_copyright_text_position',array(
        'default' => 'Center',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_copyright_text_position',array(
        'type' => 'radio',
        'label'     => __('Copyright Text Position', 'home-interior-decor'),
        'description'   => __('This option work for Copyright', 'home-interior-decor'),
        'section' => 'home_interior_decor_footer_copyright_section',
        'choices' => array(
            'Right' => __('Right','home-interior-decor'),
            'Left' => __('Left','home-interior-decor'),
            'Center' => __('Center','home-interior-decor')
        ),
	) );

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_copyright_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_copyright_pro_version_logo', array(
        'section'     => 'home_interior_decor_footer_copyright_section',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	//Mobile resposnsive
	$wp_customize->add_section('home_interior_decor_mobile_media_option',array(
		'title'         => __('Mobile Responsive media', 'home-interior-decor'),
		'description' => __('Control will not function if the toggle in the main settings is off.', 'home-interior-decor'),
		'priority' => 5,
		'panel' => 'home_interior_decor_panel_id'
	) );

	$wp_customize->add_setting( 'home_interior_decor_mobile_blog_description', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new home_interior_decor_Toggle_Control( $wp_customize, 'home_interior_decor_mobile_blog_description', array(
		'label'       => esc_html__( 'Show / Hide Blog Page Description', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_mobile_media_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_mobile_blog_description',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_return_to_header_mob', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_return_to_header_mob', array(
		'label'       => esc_html__( 'Show / Hide Return to header', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_mobile_media_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_return_to_header_mob',
	) ) );
	$wp_customize->add_setting( 'home_interior_decor_slider_buttom_mob', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_slider_buttom_mob', array(
		'label'       => esc_html__( 'Show / Hide Slider Button', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_mobile_media_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_slider_buttom_mob',
	) ) );
	$wp_customize->add_setting( 'home_interior_decor_related_post_mob', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_related_post_mob', array(
		'label'       => esc_html__( 'Show / Hide Related Post', 'home-interior-decor' ),
		'section'     => 'home_interior_decor_mobile_media_option',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_related_post_mob',
	) ) );

	// Pro Version
    $wp_customize->add_setting( 'home_interior_decor_responsive_pro_version_logo', array(
        'sanitize_callback' => 'home_interior_decor_sanitize_custom_control'
    ));
    $wp_customize->add_control( new home_interior_decor_Customize_Pro_Version ( $wp_customize,'home_interior_decor_responsive_pro_version_logo', array(
        'section'     => 'home_interior_decor_mobile_media_option',
        'type'        => 'pro_options',
        'label'       => esc_html__( 'Features ', 'home-interior-decor' ),
        'description' => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL ),
        'priority'    => 100
    )));

	$wp_customize->get_setting( 'blogname' )->transport          = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport   = 'postMessage';

	//site Title
	$wp_customize->selective_refresh->add_partial( 'blogname', array(
		'selector' => '.site-title a',
		'render_callback' => 'home_interior_decor_customize_partial_blogname',
	) );

	$wp_customize->selective_refresh->add_partial( 'blogdescription', array(
		'selector' => '.site-description',
		'render_callback' => 'home_interior_decor_customize_partial_blogdescription',
	) );

	$wp_customize->add_setting( 'home_interior_decor_site_title', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_site_title', array(
		'label'       => esc_html__( 'Show / Hide Site Title', 'home-interior-decor' ),
		'section'     => 'title_tagline',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_site_title',
	) ) );

	// logo site title size
	$wp_customize->add_setting('home_interior_decor_site_title_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_site_title_font_size',array(
		'label'	=> __('Site Title Font Size in PX','home-interior-decor'),
		'section'	=> 'title_tagline',
		'setting'	=> 'home_interior_decor_site_title_font_size',
		'type'	=> 'number',
		'input_attrs' => array(
		    'step'             => 1,
			'min'              => 0,
			'max'              => 30,
			),
	));

	$wp_customize->add_setting( 'home_interior_decor_site_tagline_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_site_tagline_color', array(
			'label'     => __('Change Site Title Color', 'home-interior-decor'),
	    'section' => 'title_tagline',
	    'settings' => 'home_interior_decor_site_tagline_color',
  	)));

	$wp_customize->add_setting( 'home_interior_decor_site_tagline', array(
		'default'           => false,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_site_tagline', array(
		'label'       => esc_html__( 'Show / Hide Site Tagline', 'home-interior-decor' ),
		'section'     => 'title_tagline',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_site_tagline',
	) ) );

	// logo site tagline size
	$wp_customize->add_setting('home_interior_decor_site_tagline_font_size',array(
		'default'	=> '',
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_site_tagline_font_size',array(
		'label'	=> __('Site Tagline Font Size in PX','home-interior-decor'),
		'section'	=> 'title_tagline',
		'setting'	=> 'home_interior_decor_site_tagline_font_size',
		'type'	=> 'number',
		'input_attrs' => array(
			'step'             => 1,
			'min'              => 0,
			'max'              => 30,
		),
	));

	$wp_customize->add_setting( 'home_interior_decor_logo_tagline_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_logo_tagline_color', array(
			'label'     => __('Change Site Tagline Color', 'home-interior-decor'),
	    'section' => 'title_tagline',
	    'settings' => 'home_interior_decor_logo_tagline_color',
  	)));

    $wp_customize->add_setting('home_interior_decor_logo_width',array(
	   'default' => 80,
	   'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_logo_width',array(
		'label'	=> esc_html__('Here You Can Customize Your Logo Size','home-interior-decor'),
		'section'	=> 'title_tagline',
		'type'		=> 'number'
	));

	$wp_customize->add_setting('home_interior_decor_per_columns',array(
		'default'=> 3,
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_per_columns',array(
		'label'	=> __('Product Per Row','home-interior-decor'),
		'section'=> 'woocommerce_product_catalog',
		'type'=> 'number'
	));

	$wp_customize->add_setting('home_interior_decor_product_per_page',array(
		'default'=> 9,
		'sanitize_callback'	=> 'home_interior_decor_sanitize_number_absint'
	));
	$wp_customize->add_control('home_interior_decor_product_per_page',array(
		'label'	=> __('Product Per Page','home-interior-decor'),
		'section'=> 'woocommerce_product_catalog',
		'type'=> 'number'
	));

	$wp_customize->add_setting( 'home_interior_decor_product_sidebar', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_product_sidebar', array(
		'label'       => esc_html__( 'Show / Hide Shop Page Sidebar', 'home-interior-decor' ),
		'section'     => 'woocommerce_product_catalog',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_product_sidebar',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_single_product_sidebar', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_single_product_sidebar', array(
		'label'       => esc_html__( 'Show / Hide Product Page Sidebar', 'home-interior-decor' ),
		'section'     => 'woocommerce_product_catalog',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_single_product_sidebar',
	) ) );

	$wp_customize->add_setting( 'home_interior_decor_related_product', array(
		'default'           => true,
		'transport'         => 'refresh',
		'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	) );
	$wp_customize->add_control( new Home_Interior_Decor_Toggle_Control( $wp_customize, 'home_interior_decor_related_product', array(
		'label'       => esc_html__( 'Show / Hide related product', 'home-interior-decor' ),
		'section'     => 'woocommerce_product_catalog',
		'type'        => 'toggle',
		'settings'    => 'home_interior_decor_related_product',
	) ) );

	
	//Page template settings
	$wp_customize->add_panel( 'home_interior_decor_page_panel_id', array(
	    'priority' => 10,
	    'capability' => 'edit_theme_options',
	    'theme_supports' => '',
	    'title' => __( 'Page Template Settings', 'home-interior-decor' ),
	    'description' => __( 'Description of what this panel does.', 'home-interior-decor' ),
	) );

	// 404 PAGE
	$wp_customize->add_section('home_interior_decor_404_page_section',array(
		'title'         => __('404 Page', 'home-interior-decor'),
		'description'   => 'Here you can customize 404 Page content.',
		'panel' => 'home_interior_decor_page_panel_id'
	) );

	$wp_customize->add_setting('home_interior_decor_edit_404_title',array(
		'default'=> __('Oops! That page cant be found.','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field',
	));
	$wp_customize->add_control('home_interior_decor_edit_404_title',array(
		'label'	=> __('Edit Title','home-interior-decor'),
		'section'=> 'home_interior_decor_404_page_section',
		'type'=> 'text',
	));

	$wp_customize->add_setting('home_interior_decor_edit_404_text',array(
		'default'=> __('It looks like nothing was found at this location. Maybe try a search?','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_edit_404_text',array(
		'label'	=> __('Edit Text','home-interior-decor'),
		'section'=> 'home_interior_decor_404_page_section',
		'type'=> 'text'
	));

	// Search Results
	$wp_customize->add_section('home_interior_decor_no_result_section',array(
		'title'         => __('Search Results', 'home-interior-decor'),
		'description'   => 'Here you can customize Search Result content.',
		'panel' => 'home_interior_decor_page_panel_id'
	) );

	$wp_customize->add_setting('home_interior_decor_edit_no_result_title',array(
		'default'=> __('Nothing Found','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field',
	));
	$wp_customize->add_control('home_interior_decor_edit_no_result_title',array(
		'label'	=> __('Edit Title','home-interior-decor'),
		'section'=> 'home_interior_decor_no_result_section',
		'type'=> 'text',
	));

	$wp_customize->add_setting('home_interior_decor_edit_no_result_text',array(
		'default'=> __('Sorry, but nothing matched your search terms. Please try again with some different keywords.','home-interior-decor'),
		'sanitize_callback'	=> 'sanitize_text_field'
	));
	$wp_customize->add_control('home_interior_decor_edit_no_result_text',array(
		'label'	=> __('Edit Text','home-interior-decor'),
		'section'=> 'home_interior_decor_no_result_section',
		'type'=> 'text'
	));

	 // Header Image Height
    $wp_customize->add_setting(
        'home_interior_decor_header_image_height',
        array(
            'default'           => 350,
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'home_interior_decor_header_image_height',
        array(
            'label'       => esc_html__( 'Header Image Height', 'home-interior-decor' ),
            'section'     => 'header_image',
            'type'        => 'number',
            'description' => esc_html__( 'Control the height of the header image. Default is 350px.', 'home-interior-decor' ),
            'input_attrs' => array(
                'min'  => 220,
                'max'  => 1000,
                'step' => 1,
            ),
        )
    );

    // Header Background Position
    $wp_customize->add_setting(
        'home_interior_decor_header_background_position',
        array(
            'default'           => 'center',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );
    $wp_customize->add_control(
        'home_interior_decor_header_background_position',
        array(
            'label'       => esc_html__( 'Header Background Position', 'home-interior-decor' ),
            'section'     => 'header_image',
            'type'        => 'select',
            'choices'     => array(
                'top'    => esc_html__( 'Top', 'home-interior-decor' ),
                'center' => esc_html__( 'Center', 'home-interior-decor' ),
                'bottom' => esc_html__( 'Bottom', 'home-interior-decor' ),
            ),
            'description' => esc_html__( 'Choose how you want to position the header image.', 'home-interior-decor' ),
        )
    );

    // Header Image Parallax Effect
    $wp_customize->add_setting(
        'home_interior_decor_header_background_attachment',
        array(
            'default'           => 1,
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'home_interior_decor_header_background_attachment',
        array(
            'label'       => esc_html__( 'Header Image Parallax', 'home-interior-decor' ),
            'section'     => 'header_image',
            'type'        => 'checkbox',
            'description' => esc_html__( 'Add a parallax effect on page scroll.', 'home-interior-decor' ),
        )
    );

    //Opacity
	$wp_customize->add_setting('home_interior_decor_header_banner_opacity_color',array(
       'default'              => '0.5',
       'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
    $wp_customize->add_control( 'home_interior_decor_header_banner_opacity_color', array(
		'label'       => esc_html__( 'Header Image Opacity','home-interior-decor' ),
		'section'     => 'header_image',
		'type'        => 'select',
		'settings'    => 'home_interior_decor_header_banner_opacity_color',
		'choices' => array(
           '0' =>  esc_attr(__('0','home-interior-decor')),
           '0.1' =>  esc_attr(__('0.1','home-interior-decor')),
           '0.2' =>  esc_attr(__('0.2','home-interior-decor')),
           '0.3' =>  esc_attr(__('0.3','home-interior-decor')),
           '0.4' =>  esc_attr(__('0.4','home-interior-decor')),
           '0.5' =>  esc_attr(__('0.5','home-interior-decor')),
           '0.6' =>  esc_attr(__('0.6','home-interior-decor')),
           '0.7' =>  esc_attr(__('0.7','home-interior-decor')),
           '0.8' =>  esc_attr(__('0.8','home-interior-decor')),
           '0.9' =>  esc_attr(__('0.9','home-interior-decor'))
		), 
	) );

   $wp_customize->add_setting( 'home_interior_decor_header_banner_image_overlay', array(
	    'default'   => true,
	    'transport' => 'refresh',
	    'sanitize_callback' => 'home_interior_decor_sanitize_checkbox',
	));
	$wp_customize->add_control( new home_interior_decor_Toggle_Control( $wp_customize, 'home_interior_decor_header_banner_image_overlay', array(
	    'label'   => esc_html__( 'Show / Hide Header Image Overlay', 'home-interior-decor' ),
	    'section' => 'header_image',
	)));

    $wp_customize->add_setting('home_interior_decor_header_banner_image_ooverlay_color', array(
		'default'           => '#000',
		'sanitize_callback' => 'sanitize_hex_color',
	));
	$wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'home_interior_decor_header_banner_image_ooverlay_color', array(
		'label'    => __('Header Image Overlay Color', 'home-interior-decor'),
		'section'  => 'header_image',
	)));

    $wp_customize->add_setting(
        'home_interior_decor_header_image_title_font_size',
        array(
            'default'           => 32,
            'sanitize_callback' => 'absint',
        )
    );
    $wp_customize->add_control(
        'home_interior_decor_header_image_title_font_size',
        array(
            'label'       => esc_html__( 'Change Header Image Title Font Size', 'home-interior-decor' ),
            'section'     => 'header_image',
            'type'        => 'number',
            'description' => esc_html__( 'Control the font Size of the header image title. Default is 32px.', 'home-interior-decor' ),
            'input_attrs' => array(
                'min'  => 10,
                'max'  => 200,
                'step' => 1,
            ),
        )
    );

	$wp_customize->add_setting( 'home_interior_decor_header_image_title_text_color', array(
	    'default' => '',
	    'sanitize_callback' => 'sanitize_hex_color'
  	));
  	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'home_interior_decor_header_image_title_text_color', array(
			'label'     => __('Change Header Image Title Color', 'home-interior-decor'),
	    'section' => 'header_image',
	    'settings' => 'home_interior_decor_header_image_title_text_color',
  	)));

  	//Woocommerce settings
	$wp_customize->add_section('home_interior_decor_woocommerce_section', array(
		'title'    => __('WooCommerce Options', 'home-interior-decor'),
		'priority' => null,
		'panel'    => 'woocommerce',
	));

	$wp_customize->add_setting('home_interior_decor_sale_tag_position',array(
        'default' => 'right',
        'sanitize_callback' => 'home_interior_decor_sanitize_choices'
	));
	$wp_customize->add_control('home_interior_decor_sale_tag_position',array(
        'type' => 'radio',
        'label'     => __('Sale Badge Position', 'home-interior-decor'),
        'description'   => __('This option work for Archieve Products', 'home-interior-decor'),
        'section' => 'home_interior_decor_woocommerce_section',
        'choices' => array(
            'left' => __('Left','home-interior-decor'),
            'right' => __('Right','home-interior-decor'),
        ),
	) );

  	$wp_customize->add_setting('home_interior_decor_woocommerce_sale_font_size',array(
		'default'=> '',
		'sanitize_callback'	=> 'absint'
	));
	$wp_customize->add_control('home_interior_decor_woocommerce_sale_font_size',array(
		'label'	=> __('Sale Font Size','home-interior-decor'),

		'section'=> 'home_interior_decor_woocommerce_section',
		'settings'    => 'home_interior_decor_woocommerce_sale_font_size',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 100,
		),
	));

	$wp_customize->add_setting('home_interior_decor_woocommerce_sale_padding_top_bottom',array(
		'default'=> '',
		'sanitize_callback'	=> 'absint'
	));
	$wp_customize->add_control('home_interior_decor_woocommerce_sale_padding_top_bottom',array(
		'label'	=> __('Sale Padding Top Bottom','home-interior-decor'),
		'section'=> 'home_interior_decor_woocommerce_section',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 100,
		),
	));

	$wp_customize->add_setting('home_interior_decor_woocommerce_sale_padding_left_right',array(
		'default'=> '',
		'sanitize_callback'	=> 'absint'
	));
	$wp_customize->add_control('home_interior_decor_woocommerce_sale_padding_left_right',array(
		'label'	=> __('Sale Padding Left Right','home-interior-decor'),
		'section'=> 'home_interior_decor_woocommerce_section',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 100,
		),
	));

	$wp_customize->add_setting( 'home_interior_decor_woocommerce_sale_border_radius', array(
		'default'              => '100',
		'transport' 		   => 'refresh',
		'sanitize_callback'    => 'absint'
	) );
	$wp_customize->add_control( 'home_interior_decor_woocommerce_sale_border_radius', array(
		'label'       => esc_html__( 'Sale Border Radius','home-interior-decor' ),
		'section'     => 'home_interior_decor_woocommerce_section',
		'type'        => 'number',
		'input_attrs' => array(
			'step'             => 2,
			'min'              => 0,
			'max'              => 100,
		),
	) );

}
add_action( 'customize_register', 'Home_Interior_Decor_Customize_register' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @since Home Interior Decor 1.0
 * @see Home_Interior_Decor_Customize_register()
 *
 * @return void
 */
function home_interior_decor_customize_partial_blogname() {
	bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @since Home Interior Decor 1.0
 * @see Home_Interior_Decor_Customize_register()
 *
 * @return void
 */
function home_interior_decor_customize_partial_blogdescription() {
	bloginfo( 'description' );
}

if ( ! defined( 'HOME_INTERIOR_DECOR_PRO_THEME_NAME' ) ) {
	define( 'HOME_INTERIOR_DECOR_PRO_THEME_NAME', esc_html__( 'Home Interior Pro Theme', 'home-interior-decor' ));
}
if ( ! defined( 'HOME_INTERIOR_DECOR_PRO_THEME_URL' ) ) {
	define( 'HOME_INTERIOR_DECOR_PRO_THEME_URL', esc_url('https://www.themespride.com/products/home-decor-wordpress-theme'));
}
if ( ! defined( 'HOME_INTERIOR_DECOR_DOCS_URL' ) ) {
	define( 'HOME_INTERIOR_DECOR_DOCS_URL', esc_url('https://page.themespride.com/demo/docs/home-interior-decor-lite/'));
}


if ( ! defined( 'HOME_INTERIOR_DECOR_TEXT' ) ) {
    define( 'HOME_INTERIOR_DECOR_TEXT', __( 'Home Interior Decor Pro','home-interior-decor' ));
}
if ( ! defined( 'HOME_INTERIOR_DECOR_BUY_TEXT' ) ) {
    define( 'HOME_INTERIOR_DECOR_BUY_TEXT', __( 'Upgrade Pro','home-interior-decor' ));
}


add_action( 'customize_register', function( $manager ) {

// Load custom sections.
load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

    $manager->register_section_type( home_interior_decor_Button::class );

    $manager->add_section(
        new home_interior_decor_Button( $manager, 'home_interior_decor_pro', [
            'title'       => esc_html( HOME_INTERIOR_DECOR_TEXT,'home-interior-decor' ),
            'priority'    => 0,
            'button_text' => __( 'GET PREMIUM', 'home-interior-decor' ),
            'button_url'  => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL )
        ] )
    );

} );

/**
 * Singleton class for handling the theme's customizer integration.
 *
 * @since  1.0.0
 * @access public
 */
final class Home_Interior_Decor_Customize {

	/**
	 * Returns the instance.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return object
	 */
	public static function get_instance() {

		static $instance = null;

		if ( is_null( $instance ) ) {
			$instance = new self;
			$instance->setup_actions();
		}

		return $instance;
	}

	/**
	 * Constructor method.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function __construct() {}

	/**
	 * Sets up initial actions.
	 *
	 * @since  1.0.0
	 * @access private
	 * @return void
	 */
	private function setup_actions() {

		// Register panels, sections, settings, controls, and partials.
		add_action( 'customize_register', array( $this, 'sections' ) );

		// Register scripts and styles for the controls.
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_control_scripts' ), 0 );
	}

	/**
	 * Sets up the customizer sections.
	 *
	 * @since  1.0.0
	 * @access public
	 * @param  object  $manager
	 * @return void
	 */
	public function sections( $manager ) {

		// Load custom sections.
		load_template( trailingslashit( get_template_directory() ) . '/inc/section-pro.php' );

		// Register custom section types.
		$manager->register_section_type( 'Home_Interior_Decor_Customize_Section_Pro' );

		// Register sections.
		$manager->add_section(
			new Home_Interior_Decor_Customize_Section_Pro(
				$manager,
				'home_interior_decor_section_pro',
				array(
					'priority'   => 9,
					'title'    => HOME_INTERIOR_DECOR_PRO_THEME_NAME,
					'pro_text' => esc_html__( 'Upgrade Pro', 'home-interior-decor' ),
					'pro_url'  => esc_url( HOME_INTERIOR_DECOR_PRO_THEME_URL, 'home-interior-decor' ),
				)
			)
		);

		// Register sections.
		$manager->add_section(
			new home_interior_decor_Customize_Section_Pro(
				$manager,
				'home_interior_decor_documentation',
				array(
					'priority'   => 500,
					'title'    => esc_html__( 'Theme Documentation', 'home-interior-decor' ),
					'pro_text' => esc_html__( 'Click Here', 'home-interior-decor' ),
					'pro_url'  => esc_url( HOME_INTERIOR_DECOR_DOCS_URL, 'home-interior-decor'),
				)
			)
		);

	}
	/**
	 * Loads theme customizer CSS.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return void
	 */
	public function enqueue_control_scripts() {

		wp_enqueue_script( 'home-interior-decor-customize-controls', trailingslashit( esc_url( get_template_directory_uri() ) ) . '/assets/js/customize-controls.js', array( 'customize-controls' ) );

		wp_enqueue_style( 'home-interior-decor-customize-controls', trailingslashit( esc_url( get_template_directory_uri() ) ) . '/assets/css/customize-controls.css' );
	}
}

// Doing this customizer thang!
Home_Interior_Decor_Customize::get_instance();