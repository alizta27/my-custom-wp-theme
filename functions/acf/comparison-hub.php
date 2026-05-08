<?php

/**
 * Comparison Hub ACF — local field registration only.
 * Dynamic card population is handled directly in template-comparison-hub.php
 * via WP_Query + saved ACF overrides per card.
 */

// Enable REST API for this field group (required for ACF Pro local PHP groups)
add_filter('acf/rest_api/item_permissions/get', function ($permission, $item) {
    if ($item && get_post_meta($item->ID ?? 0, '_wp_page_template', true) === 'template-comparison-hub.php') {
        return true;
    }
    return $permission;
}, 10, 2);

if (function_exists('acf_add_local_field_group')) {

    acf_add_local_field_group(array(
        'key' => 'group_comparison_hub',
        'title' => 'Comparison Hub',
        'show_in_rest' => 1, // expose fields in REST API
        'fields' => array(
            // ── Hero ──────────────────────────────────────────────
            array(
                'key' => 'field_hub_hero_badge',
                'label' => 'Hero Badge',
                'name' => 'hub_hero_badge',
                'type' => 'text',
                'default_value' => 'Compare and Switch',
            ),
            array(
                'key' => 'field_hub_hero_title',
                'label' => 'Hero Title',
                'name' => 'hub_hero_title',
                'type' => 'text',
                'default_value' => 'GrowReach vs The Alternatives',
            ),
            array(
                'key' => 'field_hub_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'hub_hero_subtitle',
                'type' => 'textarea',
                'rows' => 3,
            ),

            // ── Trust Bar ───────────────────────────────────────
            array(
                'key' => 'field_hub_trust_1',
                'label' => 'Trust Item 1',
                'name' => 'hub_trust_1',
                'type' => 'text',
                'default_value' => 'Enterprise-Grade Safety',
            ),
            array(
                'key' => 'field_hub_trust_2',
                'label' => 'Trust Item 2',
                'name' => 'hub_trust_2',
                'type' => 'text',
                'default_value' => '100% Cloud-Based',
            ),
            array(
                'key' => 'field_hub_trust_3',
                'label' => 'Trust Item 3',
                'name' => 'hub_trust_3',
                'type' => 'text',
                'default_value' => '24/7 Live Support',
            ),
            array(
                'key' => 'field_hub_trust_4',
                'label' => 'Trust Item 4',
                'name' => 'hub_trust_4',
                'type' => 'text',
                'default_value' => 'Setup in 5 Minutes',
            ),

            // ── Comparison Cards ────────────────────────────────
            array(
                'key' => 'field_hub_comparisons',
                'label' => 'Comparison Cards',
                'name' => 'hub_comparisons',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Competitor',
                'sub_fields' => array(
                    array(
                        'key' => 'field_hub_comp_page_id',
                        'label' => 'Comparison Page',
                        'name' => 'page_id',
                        'type' => 'post_object',
                        'post_type' => array('page'),
                        'post_status' => array('publish'),
                        'return_format' => 'id',
                        'ui' => 1,
                    ),
                    array(
                        'key' => 'field_hub_comp_name',
                        'label' => 'Competitor Name (optional override)',
                        'name' => 'competitor_name',
                        'type' => 'text',
                        'placeholder' => 'Leave blank to use auto-generated name',
                    ),
                    array(
                        'key' => 'field_hub_comp_url',
                        'label' => 'Comparison Page URL',
                        'name' => 'comparison_url',
                        'type' => 'url',
                    ),
                    array(
                        'key' => 'field_hub_comp_desc',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 3,
                    ),
                    array(
                        'key' => 'field_hub_comp_price',
                        'label' => 'Competitor Price',
                        'name' => 'competitor_price',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_hub_comp_variant',
                        'label' => 'Card Variant',
                        'name' => 'variant',
                        'type' => 'select',
                        'choices' => array(
                            'blue'   => 'Blue',
                            'purple' => 'Purple',
                            'green'  => 'Green',
                        ),
                        'default_value' => 'blue',
                    ),
                    array(
                        'key' => 'field_hub_comp_features',
                        'label' => 'Features',
                        'name' => 'features',
                        'type' => 'repeater',
                        'layout' => 'row',
                        'button_label' => 'Add Feature',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_hub_feat_gr',
                                'label' => 'GrowReach Feature',
                                'name' => 'growreach_feature',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_hub_feat_comp',
                                'label' => 'Competitor Feature',
                                'name' => 'competitor_feature',
                                'type' => 'text',
                            ),
                            array(
                                'key' => 'field_hub_feat_status',
                                'label' => 'Status',
                                'name' => 'status',
                                'type' => 'select',
                                'choices' => array(
                                    'win'     => 'GrowReach Wins (green check)',
                                    'neutral' => 'Neutral (gray dash)',
                                    'lose'    => 'Competitor Wins (red x)',
                                ),
                                'default_value' => 'win',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_hub_comp_win_message',
                        'label' => 'Win Message',
                        'name' => 'win_message',
                        'type' => 'text',
                    ),
                ),
            ),

            // ── Bottom CTA ───────────────────────────────────────
            array(
                'key' => 'field_hub_cta_title',
                'label' => 'CTA Title',
                'name' => 'hub_cta_title',
                'type' => 'text',
                'default_value' => 'Stop Paying More for Less',
            ),
            array(
                'key' => 'field_hub_cta_subtitle',
                'label' => 'CTA Subtitle',
                'name' => 'hub_cta_subtitle',
                'type' => 'textarea',
                'rows' => 2,
            ),
            array(
                'key' => 'field_hub_cta_button_text',
                'label' => 'CTA Button Text',
                'name' => 'hub_cta_button_text',
                'type' => 'text',
                'default_value' => 'Start Free Trial',
            ),
            array(
                'key' => 'field_hub_cta_button_url',
                'label' => 'CTA Button URL',
                'name' => 'hub_cta_button_url',
                'type' => 'url',
                'default_value' => 'https://dashboard.growreach.app',
            ),
            array(
                'key' => 'field_hub_cta_disclaimer',
                'label' => 'CTA Disclaimer',
                'name' => 'hub_cta_disclaimer',
                'type' => 'text',
                'default_value' => 'No credit card required · Cancel anytime · 15-day free trial',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'template-comparison-hub.php',
                ),
            ),
        ),
    ));

}
