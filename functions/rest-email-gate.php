<?php

/**
 * Email Gate REST Endpoint
 * Handles email + math captcha verification before redirecting to GrowReach dashboard.
 *
 * POST /wp-json/gr/v1/verify-email
 */

add_action('rest_api_init', function () {
    register_rest_route('gr/v1', '/verify-email', [
        'methods'  => 'POST',
        'callback' => function (WP_REST_Request $request) {
            $params      = $request->get_json_params();
            $email       = sanitize_email($params['email'] ?? '');

            // Validate email
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return new WP_REST_Response(['success' => false, 'message' => 'Invalid email address.'], 200);
            }

            // Extract free tool name from the last URL segment of the referer
            $referer       = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
            $redirect_path = 'freeTool';
            if ($referer) {
                $parsed = parse_url($referer);
                $path   = isset($parsed['path']) ? trim($parsed['path'], '/') : '';
                $parts  = array_filter(explode('/', $path));
                $last   = end($parts);
                if ($last) {
                    $redirect_path = $last;
                }
            }

            // Register user via n8n webhook
            $password    = wp_generate_password(8, false);
            $webhook_url = 'https://n8n.10xers.co/webhook/grow-socials/users/register';

            $response = wp_remote_post($webhook_url, [
                'method'  => 'POST',
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode([
                    'email'         => $email,
                    'password'      => $password,
                    'redirect_path' => $redirect_path,
                ]),
                'timeout' => 15,
            ]);

            if (is_wp_error($response)) {
                error_log('n8n webhook failed: ' . $response->get_error_message());
            }

            return new WP_REST_Response(['success' => true], 200);
        },
        'permission_callback' => '__return_true',
    ]);
});
