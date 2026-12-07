<?php
/**
 * Plugin Name: True Diesel SEO Configuration
 */

defined('ABSPATH') || exit;

add_filter('pre_get_document_title', function ($title) {
    if (is_page(6)) {
        return 'Services | Truck & Trailer Repair, CVIP | True Diesel';
    }
    return $title;
});

add_action('wp_head', function () {
    if (is_page(6)) {
        echo '<meta name="description" content="Heavy-duty truck, trailer and bus repair, diagnostics, maintenance and CVIP inspections in Lethbridge, Alberta.">';
    }
}, 5);
