<?php
/**
 * Plugin Name: WP Courses Plugin
 * Description: Custom plugin for managing courses with API integration.
 * Version: 1.0
 * Author: Hesham Ali
 */

if (!defined('ABSPATH')) exit;

// Register Custom Post Type
function wcp_register_courses() {
    register_post_type('course', [
        'label' => 'Courses',
        'public' => true,
        'supports' => ['title', 'editor', 'thumbnail'],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'wcp_register_courses');

// Simple API Fetch Example
function wcp_fetch_external_data() {
    $response = wp_remote_get('https://jsonplaceholder.typicode.com/posts/1');

    if (is_wp_error($response)) return null;

    return json_decode(wp_remote_retrieve_body($response), true);
}

// Custom REST API Endpoint
add_action('rest_api_init', function () {
    register_rest_route('wcp/v1', '/data', [
        'methods' => 'GET',
        'callback' => 'wcp_fetch_external_data',
    ]);
});
