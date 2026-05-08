<?php

/**
 * Article Post REST Endpoint
 * Accepts the raw article JSON payload, runs it through Article_Section_Blocks,
 * then creates the post using ACF's update_field() so all field references
 * (value key + _reference key) are created correctly.
 *
 * POST /wp-json/gr-articles/v1/create
 * Body: raw JSON payload (same format as article-payload-sample.json)
 * Auth: any logged-in user who can edit posts
 */

add_action('rest_api_init', function () {
    register_rest_route('gr-articles/v1', '/create', [
        'methods'             => 'POST',
        'callback'            => function (WP_REST_Request $request) {
            $payload = $request->get_json_params();

            if (! is_array($payload) || empty($payload['title'])) {
                return new WP_REST_Response([
                    'error' => 'Invalid payload. Requires at least a "title" field.',
                ], 400);
            }

            $user_id = get_current_user_id();
            if (! $user_id || ! user_can($user_id, 'edit_posts')) {
                return new WP_REST_Response([
                    'error' => 'Authentication required. Must be logged in as a user who can edit posts.',
                ], 401);
            }

            require_once get_template_directory() . '/class/class-article-section-blocks.php';

            $rest_payload = Article_Section_Blocks::build_rest_payload($payload);

            // Create the post — content includes the block comment HTML
            $post_data = [
                'post_title'   => $rest_payload['title'],
                'post_status'  => $rest_payload['status'] ?? 'draft',
                'post_content' => $rest_payload['content'] ?? '',
                'post_type'    => 'post',
                'post_author'  => $user_id,
                'post_category' => $rest_payload['categories'] ?? [],
            ];

            $post_id = wp_insert_post($post_data, true);

            if (is_wp_error($post_id)) {
                return new WP_REST_Response([
                    'error'   => 'wp_insert_post failed.',
                    'details' => $post_id->get_error_message(),
                ], 500);
            }

            // Use ACF's update_field() for every meta value.
            // update_field() creates both the value key AND the _reference key
            // that ACF needs to resolve the field during get_field() calls.
            // This is the same function ACF calls when saving via the admin UI.
            if (! empty($rest_payload['meta'])) {
                foreach ($rest_payload['meta'] as $field_key => $value) {
                    update_field($field_key, $value, $post_id);
                }
            }

            // Set featured media if provided
            if (! empty($rest_payload['featured_media'])) {
                set_post_thumbnail($post_id, (int) $rest_payload['featured_media']);
            }

            // Return the full post via REST so the response matches wp/v2/posts format
            $wp_request  = new WP_REST_Request('GET', '/wp/v2/posts/' . $post_id);
            $get_response = rest_do_request($wp_request);

            return new WP_REST_Response($get_response->get_data(), 200);
        },
        'permission_callback' => function () {
            return current_user_can('edit_posts');
        },
    ]);
});
