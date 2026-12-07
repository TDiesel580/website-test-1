<?php
/**
 * Plugin Name: True Diesel Sitemap Configuration
 * Description: Include only public WordPress pages in XML sitemaps.
 */

add_filter('wp_sitemaps_post_types', function ($post_types) {
    return isset($post_types['page'])
        ? array('page' => $post_types['page'])
        : array();
});

add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    if ($name === 'users' || $name === 'taxonomies') {
        return false;
    }

    return $provider;
}, 10, 2);

// Exclude Technology Solutions from search engine indexing.
add_filter('wp_robots', function ($robots) {
    if (is_page(56)) {
        unset($robots['index']);
        $robots['noindex'] = true;
    }

    return $robots;
});

// Exclude Technology Solutions from XML sitemaps.
add_filter('wp_sitemaps_posts_query_args', function ($args, $post_type) {
    if ($post_type === 'page') {
        $args['post__not_in'] = array_unique(array_merge(
            $args['post__not_in'] ?? array(),
            array(56)
        ));
    }

    return $args;
}, 10, 2);
