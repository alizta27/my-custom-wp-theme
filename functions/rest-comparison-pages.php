<?php

/**
 * Comparison Pages REST Endpoint
 * Returns all published pages using the page-comparison.php template.
 *
 * GET /wp-json/gr/v1/comparison-pages
 */

add_action('rest_api_init', function () {
    register_rest_route('gr/v1', '/comparison-pages', [
        'methods'  => 'GET',
        'callback' => function () {
            $comp_pages = new WP_Query([
                'post_type' => 'page',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'meta_key' => '_wp_page_template',
                'meta_value' => 'page-comparison.php',
                'orderby' => 'title',
                'order' => 'ASC',
            ]);

            $pages = [];
            foreach ($comp_pages->posts as $p) {
                $title = get_the_title($p);
                if (preg_match('/^Best\s+(.+?)\s+Alternative$/i', $title, $m)) {
                    $competitor = trim($m[1]);
                    $pages[] = [
                        'id' => (int) $p->ID,
                        'title' => $title,
                        'competitor_name' => ucwords(strtolower($competitor)),
                        'url' => get_permalink($p->ID),
                    ];
                }
            }

            return new WP_REST_Response(['pages' => $pages], 200);
        },
        'permission_callback' => '__return_true',
    ]);
});
