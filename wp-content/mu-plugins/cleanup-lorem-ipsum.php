<?php
/*
Plugin Name: Clean Lorem Ipsum Text Site-Wide
Description: Automatically removes placeholder 'Lorem ipsum' descriptions from product categories, pages, and posts across the entire website.
*/

defined('ABSPATH') || exit;

add_action('init', function() {
    if (get_transient('lorem_ipsum_cleaned_v2')) {
        return;
    }

    global $wpdb;
    
    // Clear Category / Taxonomy descriptions containing Lorem ipsum
    $wpdb->query("UPDATE {$wpdb->term_taxonomy} SET description = '' WHERE description LIKE '%Lorem%' OR description LIKE '%ipsum%'");

    // Clear post excerpts / content containing Lorem ipsum placeholder text
    $wpdb->query("UPDATE {$wpdb->posts} SET post_content = REPLACE(post_content, 'Lorem ipsum dolor sit amet.', '') WHERE post_content LIKE '%Lorem%'");
    $wpdb->query("UPDATE {$wpdb->posts} SET post_excerpt = '' WHERE post_excerpt LIKE '%Lorem%'");

    set_transient('lorem_ipsum_cleaned_v2', true, DAY_IN_SECONDS);
});

// Filter to prevent any remaining Lorem ipsum text from displaying on archive/category descriptions
add_filter('woocommerce_taxonomy_archive_description_raw', function($description) {
    if (stripos($description, 'lorem') !== false) {
        return '';
    }
    return $description;
});

add_filter('get_the_archive_description', function($description) {
    if (stripos($description, 'lorem') !== false) {
        return '';
    }
    return $description;
});
