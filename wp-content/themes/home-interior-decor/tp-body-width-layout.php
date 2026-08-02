<?php

$home_interior_decor_tp_theme_css = '';

$home_interior_decor_theme_lay = get_theme_mod( 'home_interior_decor_tp_body_layout_settings','Full');
if($home_interior_decor_theme_lay == 'Container'){
$home_interior_decor_tp_theme_css .='body{';
$home_interior_decor_tp_theme_css .='max-width: 1140px; width: 100%; padding-right: 15px; padding-left: 15px; margin-right: auto; margin-left: auto;';
$home_interior_decor_tp_theme_css .='}';
$home_interior_decor_tp_theme_css .='@media screen and (max-width:575px){';
$home_interior_decor_tp_theme_css .='body{';
	$home_interior_decor_tp_theme_css .='max-width: 100%; padding-right:0px; padding-left: 0px';
$home_interior_decor_tp_theme_css .='} }';
$home_interior_decor_tp_theme_css .='.scrolled{';
$home_interior_decor_tp_theme_css .='width: auto; left:0; right:0;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_theme_lay == 'Container Fluid'){
$home_interior_decor_tp_theme_css .='body{';
$home_interior_decor_tp_theme_css .='width: 100%;padding-right: 15px;padding-left: 15px;margin-right: auto;margin-left: auto;';
$home_interior_decor_tp_theme_css .='}';
$home_interior_decor_tp_theme_css .='@media screen and (max-width:575px){';
$home_interior_decor_tp_theme_css .='body{';
	$home_interior_decor_tp_theme_css .='max-width: 100%; padding-right:0px; padding-left:0px';
$home_interior_decor_tp_theme_css .='} }';
$home_interior_decor_tp_theme_css .='.scrolled{';
$home_interior_decor_tp_theme_css .='width: auto; left:0; right:0;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_theme_lay == 'Full'){
$home_interior_decor_tp_theme_css .='body{';
$home_interior_decor_tp_theme_css .='max-width: 100%;';
$home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_scroll_position = get_theme_mod( 'home_interior_decor_scroll_top_position','Right');
if($home_interior_decor_scroll_position == 'Right'){
$home_interior_decor_tp_theme_css .='#return-to-top{';
$home_interior_decor_tp_theme_css .='right: 20px;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_scroll_position == 'Left'){
$home_interior_decor_tp_theme_css .='#return-to-top{';
$home_interior_decor_tp_theme_css .='left: 20px;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_scroll_position == 'Center'){
$home_interior_decor_tp_theme_css .='#return-to-top{';
$home_interior_decor_tp_theme_css .='right: 50%;left: 50%;';
$home_interior_decor_tp_theme_css .='}';
}

// related post
$home_interior_decor_related_post_mob = get_theme_mod('home_interior_decor_related_post_mob', true);
$home_interior_decor_related_post = get_theme_mod('home_interior_decor_remove_related_post', true);
$home_interior_decor_tp_theme_css .= '.related-post-block {';
if ($home_interior_decor_related_post == false) {
    $home_interior_decor_tp_theme_css .= 'display: none;';
}
$home_interior_decor_tp_theme_css .= '}';
$home_interior_decor_tp_theme_css .= '@media screen and (max-width: 575px) {';
if ($home_interior_decor_related_post == false || $home_interior_decor_related_post_mob == false) {
    $home_interior_decor_tp_theme_css .= '.related-post-block { display: none; }';
}
$home_interior_decor_tp_theme_css .= '}';

// slider btn
$home_interior_decor_slider_buttom_mob = get_theme_mod('home_interior_decor_slider_buttom_mob', true);
$home_interior_decor_slider_button = get_theme_mod('home_interior_decor_slider_button', true);
$home_interior_decor_tp_theme_css .= '#slider .more-btn {';
if ($home_interior_decor_slider_button == false) {
    $home_interior_decor_tp_theme_css .= 'display: none;';
}
$home_interior_decor_tp_theme_css .= '}';
$home_interior_decor_tp_theme_css .= '@media screen and (max-width: 575px) {';
if ($home_interior_decor_slider_button == false || $home_interior_decor_slider_buttom_mob == false) {
    $home_interior_decor_tp_theme_css .= '#slider .more-btn { display: none; }';
}
$home_interior_decor_tp_theme_css .= '}';

//return to header mobile               
$home_interior_decor_return_to_header_mob = get_theme_mod('home_interior_decor_return_to_header_mob', true);
$home_interior_decor_return_to_header = get_theme_mod('home_interior_decor_return_to_header', true);
$home_interior_decor_tp_theme_css .= '.return-to-header{';
if ($home_interior_decor_return_to_header == false) {
    $home_interior_decor_tp_theme_css .= 'display: none;';
}
$home_interior_decor_tp_theme_css .= '}';
$home_interior_decor_tp_theme_css .= '@media screen and (max-width: 575px) {';
if ($home_interior_decor_return_to_header == false || $home_interior_decor_return_to_header_mob == false) {
    $home_interior_decor_tp_theme_css .= '.return-to-header{ display: none; }';
}
$home_interior_decor_tp_theme_css .= '}';


//blog description              
$home_interior_decor_mobile_blog_description = get_theme_mod('home_interior_decor_mobile_blog_description', true);
$home_interior_decor_tp_theme_css .= '@media screen and (max-width: 575px) {';
if ($home_interior_decor_mobile_blog_description == false) {
    $home_interior_decor_tp_theme_css .= '.blog-description{ display: none; }';
}
$home_interior_decor_tp_theme_css .= '}';


$home_interior_decor_footer_widget_image = get_theme_mod('home_interior_decor_footer_widget_image');
if($home_interior_decor_footer_widget_image != false){
$home_interior_decor_tp_theme_css .='#footer{';
$home_interior_decor_tp_theme_css .='background: url('.esc_attr($home_interior_decor_footer_widget_image).');';
$home_interior_decor_tp_theme_css .='}';
}

//Social icon Font size
$home_interior_decor_social_icon_fontsize = get_theme_mod('home_interior_decor_social_icon_fontsize');
$home_interior_decor_tp_theme_css .='.social-media a i{';
$home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_social_icon_fontsize).'px;';
$home_interior_decor_tp_theme_css .='}';

// site title and tagline font size option
$home_interior_decor_site_title_font_size = get_theme_mod('home_interior_decor_site_title_font_size', ''); {
$home_interior_decor_tp_theme_css .='.logo h1 a, .logo p a{';
$home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_site_title_font_size).'px !important;';
$home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_site_tagline_font_size = get_theme_mod('home_interior_decor_site_tagline_font_size', '');{
$home_interior_decor_tp_theme_css .='.logo p{';
$home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_site_tagline_font_size).'px;';
$home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_related_product = get_theme_mod('home_interior_decor_related_product',true);
if($home_interior_decor_related_product == false){
$home_interior_decor_tp_theme_css .='.related.products{';
	$home_interior_decor_tp_theme_css .='display: none;';
$home_interior_decor_tp_theme_css .='}';
}

//menu font size
$home_interior_decor_menu_font_size = get_theme_mod('home_interior_decor_menu_font_size', '');{
$home_interior_decor_tp_theme_css .='.main-navigation a, .main-navigation li.page_item_has_children:after, .main-navigation li.menu-item-has-children:after{';
	$home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_menu_font_size).'px;';
$home_interior_decor_tp_theme_css .='}';
}

// menu text transform
$home_interior_decor_menu_text_tranform = get_theme_mod( 'home_interior_decor_menu_text_tranform','');
if($home_interior_decor_menu_text_tranform == 'Uppercase'){
$home_interior_decor_tp_theme_css .='.main-navigation a {';
	$home_interior_decor_tp_theme_css .='text-transform: uppercase;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_text_tranform == 'Lowercase'){
$home_interior_decor_tp_theme_css .='.main-navigation a {';
	$home_interior_decor_tp_theme_css .='text-transform: lowercase;';
$home_interior_decor_tp_theme_css .='}';
}
else if($home_interior_decor_menu_text_tranform == 'Capitalize'){
$home_interior_decor_tp_theme_css .='.main-navigation a {';
	$home_interior_decor_tp_theme_css .='text-transform: capitalize;';
$home_interior_decor_tp_theme_css .='}';
}

//sale position
$home_interior_decor_scroll_position = get_theme_mod( 'home_interior_decor_sale_tag_position','right');
if($home_interior_decor_scroll_position == 'right'){
$home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale{';
    $home_interior_decor_tp_theme_css .='right: 25px !important;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_scroll_position == 'left'){
$home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale{';
    $home_interior_decor_tp_theme_css .='left: 25px !important; right: auto !important;';
$home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_woocommerce_sale_font_size = get_theme_mod('home_interior_decor_woocommerce_sale_font_size');
if($home_interior_decor_woocommerce_sale_font_size != false){
    $home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale, .woocommerce span.onsale{';
        $home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_woocommerce_sale_font_size).'px;';
    $home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_woocommerce_sale_padding_top_bottom = get_theme_mod('home_interior_decor_woocommerce_sale_padding_top_bottom');
if($home_interior_decor_woocommerce_sale_padding_top_bottom != false){
    $home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale, .woocommerce span.onsale{';
        $home_interior_decor_tp_theme_css .='padding-top: '.esc_attr($home_interior_decor_woocommerce_sale_padding_top_bottom).'px; padding-bottom: '.esc_attr($home_interior_decor_woocommerce_sale_padding_top_bottom).'px;';
    $home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_woocommerce_sale_padding_left_right = get_theme_mod('home_interior_decor_woocommerce_sale_padding_left_right');
if($home_interior_decor_woocommerce_sale_padding_left_right != false){
    $home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale, .woocommerce span.onsale{';
        $home_interior_decor_tp_theme_css .='padding-left: '.esc_attr($home_interior_decor_woocommerce_sale_padding_left_right).'px !Important; padding-right: '.esc_attr($home_interior_decor_woocommerce_sale_padding_left_right).'px !important;';
    $home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_woocommerce_sale_border_radius = get_theme_mod('home_interior_decor_woocommerce_sale_border_radius', 100);
if($home_interior_decor_woocommerce_sale_border_radius != false){
    $home_interior_decor_tp_theme_css .='.woocommerce ul.products li.product .onsale, .woocommerce span.onsale{';
        $home_interior_decor_tp_theme_css .='border-radius: '.esc_attr($home_interior_decor_woocommerce_sale_border_radius).'% !important;';
    $home_interior_decor_tp_theme_css .='}';
}

//Font Weight
$home_interior_decor_menu_font_weight = get_theme_mod( 'home_interior_decor_menu_font_weight','');
if($home_interior_decor_menu_font_weight == '100'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 100;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '200'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 200;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '300'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 300;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '400'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 400;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '500'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 500;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '600'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 600;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '700'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 700;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '800'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 800;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_menu_font_weight == '900'){
$home_interior_decor_tp_theme_css .='.main-navigation a{';
    $home_interior_decor_tp_theme_css .='font-weight: 900;';
$home_interior_decor_tp_theme_css .='}';
}

/*------------- Blog Page------------------*/
$home_interior_decor_post_image_round = get_theme_mod('home_interior_decor_post_image_round', 0);
if($home_interior_decor_post_image_round != false){
    $home_interior_decor_tp_theme_css .='.blog .box-image img{';
        $home_interior_decor_tp_theme_css .='border-radius: '.esc_attr($home_interior_decor_post_image_round).'px;';
    $home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_post_image_width = get_theme_mod('home_interior_decor_post_image_width', '');
if($home_interior_decor_post_image_width != false){
    $home_interior_decor_tp_theme_css .='.blog .box-image img{';
        $home_interior_decor_tp_theme_css .='Width: '.esc_attr($home_interior_decor_post_image_width).'px;';
    $home_interior_decor_tp_theme_css .='}';
}

$home_interior_decor_post_image_length = get_theme_mod('home_interior_decor_post_image_length', '');
if($home_interior_decor_post_image_length != false){
    $home_interior_decor_tp_theme_css .='.blog .box-image img{';
        $home_interior_decor_tp_theme_css .='height: '.esc_attr($home_interior_decor_post_image_length).'px;';
    $home_interior_decor_tp_theme_css .='}';
}

// footer widget title font size
$home_interior_decor_footer_widget_title_font_size = get_theme_mod('home_interior_decor_footer_widget_title_font_size', '');{
$home_interior_decor_tp_theme_css .='#footer h3, #footer h2.wp-block-heading{';
    $home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_footer_widget_title_font_size).'px;';
$home_interior_decor_tp_theme_css .='}';
}

// Copyright text font size
$home_interior_decor_footer_copyright_font_size = get_theme_mod('home_interior_decor_footer_copyright_font_size', '');{
$home_interior_decor_tp_theme_css .='#footer .site-info p{';
    $home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_footer_copyright_font_size).'px;';
$home_interior_decor_tp_theme_css .='}';
}

// copyright padding
$home_interior_decor_footer_copyright_top_bottom_padding = get_theme_mod('home_interior_decor_footer_copyright_top_bottom_padding', '');
if ($home_interior_decor_footer_copyright_top_bottom_padding !== '') { 
    $home_interior_decor_tp_theme_css .= '.site-info {';
    $home_interior_decor_tp_theme_css .= 'padding-top: ' . esc_attr($home_interior_decor_footer_copyright_top_bottom_padding) . 'px;';
    $home_interior_decor_tp_theme_css .= 'padding-bottom: ' . esc_attr($home_interior_decor_footer_copyright_top_bottom_padding) . 'px;';
    $home_interior_decor_tp_theme_css .= '}';
}

// copyright position
$home_interior_decor_copyright_text_position = get_theme_mod( 'home_interior_decor_copyright_text_position','Center');
if($home_interior_decor_copyright_text_position == 'Center'){
$home_interior_decor_tp_theme_css .='#footer .site-info p{';
$home_interior_decor_tp_theme_css .='text-align:center;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_copyright_text_position == 'Left'){
$home_interior_decor_tp_theme_css .='#footer .site-info p{';
$home_interior_decor_tp_theme_css .='text-align:left;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_copyright_text_position == 'Right'){
$home_interior_decor_tp_theme_css .='#footer .site-info p{';
$home_interior_decor_tp_theme_css .='text-align:right;';
$home_interior_decor_tp_theme_css .='}';
}

// Header Image title font size
$home_interior_decor_header_image_title_font_size = get_theme_mod('home_interior_decor_header_image_title_font_size', '32');{
$home_interior_decor_tp_theme_css .='.box-text h2{';
    $home_interior_decor_tp_theme_css .='font-size: '.esc_attr($home_interior_decor_header_image_title_font_size).'px;';
$home_interior_decor_tp_theme_css .='}';
}

/*--------------------------- banner image Opacity -------------------*/
    $home_interior_decor_theme_lay = get_theme_mod( 'home_interior_decor_header_banner_opacity_color','0.5');
        if($home_interior_decor_theme_lay == '0'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.1'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.1';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.2'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.2';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.3'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.3';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.4'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.4';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.5'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.5';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.6'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.6';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.7'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.7';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.8'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.8';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '0.9'){
            $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
                $home_interior_decor_tp_theme_css .='opacity:0.9';
            $home_interior_decor_tp_theme_css .='}';
        }else if($home_interior_decor_theme_lay == '1'){
            $home_interior_decor_tp_theme_css .='#slider img{';
                $home_interior_decor_tp_theme_css .='opacity:1';
            $home_interior_decor_tp_theme_css .='}';
        }

    $home_interior_decor_header_banner_image_overlay = get_theme_mod('home_interior_decor_header_banner_image_overlay', true);
    if($home_interior_decor_header_banner_image_overlay == false){
        $home_interior_decor_tp_theme_css .='.single-page-img, .featured-image{';
            $home_interior_decor_tp_theme_css .='opacity:1;';
        $home_interior_decor_tp_theme_css .='}';
    }

    $home_interior_decor_header_banner_image_ooverlay_color = get_theme_mod('home_interior_decor_header_banner_image_ooverlay_color', true);
    if($home_interior_decor_header_banner_image_ooverlay_color != false){
        $home_interior_decor_tp_theme_css .='.box-image-page{';
            $home_interior_decor_tp_theme_css .='background-color: '.esc_attr($home_interior_decor_header_banner_image_ooverlay_color).';';
        $home_interior_decor_tp_theme_css .='}';
    }

    /*------------------ Slider CSS -------------------*/
    $home_interior_decor_slider_opacity_setting = get_theme_mod('home_interior_decor_slider_opacity_setting', true);
    $home_interior_decor_image_opacity_color    = get_theme_mod('home_interior_decor_image_opacity_color', '');
    $home_interior_decor_slider_opacity         = get_theme_mod('home_interior_decor_slider_opacity', '0.5');

    if ($home_interior_decor_slider_opacity_setting) {
        // Apply opacity value to slider image
        if ($home_interior_decor_slider_opacity !== '') {
            $home_interior_decor_tp_theme_css .= '#slider img {';
            $home_interior_decor_tp_theme_css .= 'opacity: ' . esc_attr($home_interior_decor_slider_opacity) . ';';
            $home_interior_decor_tp_theme_css .= '}';
        }

        // Apply background color to slider if defined
        if ($home_interior_decor_image_opacity_color !== '') {
            $home_interior_decor_tp_theme_css .= '#slider {';
            $home_interior_decor_tp_theme_css .= 'background-color: ' . esc_attr($home_interior_decor_image_opacity_color) . ';';
            $home_interior_decor_tp_theme_css .= '}';
        }
    } else {
        // If setting is disabled, force full opacity
        $home_interior_decor_tp_theme_css .= '#slider img {';
        $home_interior_decor_tp_theme_css .= 'opacity: 0.5;';
        $home_interior_decor_tp_theme_css .= '}';
    }

    //First Cap ( Blog Post )
    $home_interior_decor_show_first_caps = get_theme_mod('home_interior_decor_show_first_caps', 'false');
    if($home_interior_decor_show_first_caps == 'true' ){
    $home_interior_decor_tp_theme_css .='.blog .page-box p:nth-of-type(1)::first-letter{';
    $home_interior_decor_tp_theme_css .=' font-size: 55px; font-weight: 600;';
    $home_interior_decor_tp_theme_css .=' margin-right: 6px;';
    $home_interior_decor_tp_theme_css .=' line-height: 1;';
    $home_interior_decor_tp_theme_css .='}';
    }elseif($home_interior_decor_show_first_caps == 'false' ){
    $home_interior_decor_tp_theme_css .='.blog .page-box p:nth-of-type(1)::first-letter {';
    $home_interior_decor_tp_theme_css .='display: none;';
    $home_interior_decor_tp_theme_css .='}';
    }

    // Menu hover effect
    $home_interior_decor_menus_item = get_theme_mod( 'home_interior_decor_menus_item_style','None');
    if($home_interior_decor_menus_item == 'None'){
        $home_interior_decor_tp_theme_css .='.main-navigation a:hover{';
            $home_interior_decor_tp_theme_css .='';
        $home_interior_decor_tp_theme_css .='}';
    }else if($home_interior_decor_menus_item == 'Zoom In'){
        $home_interior_decor_tp_theme_css .='.main-navigation a:hover{';
            $home_interior_decor_tp_theme_css .='transition: all 0.3s ease-in-out !important; transform: scale(1.2) !important;';
        $home_interior_decor_tp_theme_css .='}';
    }

    
// footer widget letter case
$home_interior_decor_footer_widget_title_text_tranform = get_theme_mod( 'home_interior_decor_footer_widget_title_text_tranform','');
if($home_interior_decor_footer_widget_title_text_tranform == 'Uppercase'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='text-transform: uppercase;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_text_tranform == 'Lowercase'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='text-transform: lowercase;';
$home_interior_decor_tp_theme_css .='}';
}
else if($home_interior_decor_footer_widget_title_text_tranform == 'Capitalize'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='text-transform: capitalize;';
$home_interior_decor_tp_theme_css .='}';
}

//Footer Font Weight
$home_interior_decor_footer_widget_title_font_weight = get_theme_mod( 'home_interior_decor_footer_widget_title_font_weight','');
if($home_interior_decor_footer_widget_title_font_weight == '100'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 100;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '200'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 200;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '300'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 300;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '400'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 400;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '500'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 500;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '600'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 600;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '700'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 700;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '800'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 800;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_font_weight == '900'){
$home_interior_decor_tp_theme_css .='#footer h2, #footer h3, #footer h1.wp-block-heading, #footer h2.wp-block-heading, #footer h3.wp-block-heading, #footer h4.wp-block-heading, #footer h5.wp-block-heading, #footer h6.wp-block-heading {';
    $home_interior_decor_tp_theme_css .='font-weight: 900;';
$home_interior_decor_tp_theme_css .='}';
}

// footer widget position
$home_interior_decor_footer_widget_title_position = get_theme_mod( 'home_interior_decor_footer_widget_title_position','');
if($home_interior_decor_footer_widget_title_position == 'Right'){
$home_interior_decor_tp_theme_css .='#footer aside.widget-area{';
$home_interior_decor_tp_theme_css .='text-align: right;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_position == 'Left'){
$home_interior_decor_tp_theme_css .='#footer aside.widget-area{';
$home_interior_decor_tp_theme_css .='text-align: left;';
$home_interior_decor_tp_theme_css .='}';
}else if($home_interior_decor_footer_widget_title_position == 'Center'){
$home_interior_decor_tp_theme_css .='#footer aside.widget-area{';
$home_interior_decor_tp_theme_css .='text-align: center;';
$home_interior_decor_tp_theme_css .='}';
}