<?php

/**
 * ACF – Features Template
 * All section fields for page-features.php
 *
 * @function acf_add_local_field_group() Provided by ACF plugin — not defined in theme
 */

add_action('acf/init', function () {

   // ============================================================
   // TAB: Hero
   // ============================================================
   $hero_fields = [
      [
         'key' => 'field_feat_hero_label',
         'label' => '— Hero Section —',
         'name' => 'feat_hero_label',
         'type' => 'message',
         'message' => '<strong>Hero Section</strong> — Title, description, benefits, button and media wrapper.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_feat_hero_title',
         'label' => 'Title',
         'name' => 'feat_hero_title',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_desc',
         'label' => 'Description',
         'name' => 'feat_hero_desc',
         'type' => 'textarea',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_benefits',
         'label' => 'Hero Benefits (Top 3)',
         'name' => 'feat_hero_benefits',
         'type' => 'repeater',
         'tab' => 'Hero',
         'max' => 3,
         'sub_fields' => [
            [
               'key' => 'field_feat_hero_benefit_text',
               'label' => 'Benefit Text',
               'name' => 'benefit_text',
               'type' => 'text',
            ]
         ]
      ],
      [
         'key' => 'field_feat_hero_btn_text',
         'label' => 'CTA Button Text',
         'name' => 'feat_hero_btn_text',
         'type' => 'text',
         'default_value' => 'Book a Demo',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_btn_link',
         'label' => 'CTA Button Link',
         'name' => 'feat_hero_btn_link',
         'type' => 'url',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_media_type',
         'label' => 'Hero Media Type',
         'name' => 'feat_hero_media_type',
         'type' => 'select',
         'choices' => [
            'video' => 'Video (URL/Embed)',
            'image' => 'Image',
         ],
         'default_value' => 'video',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_image',
         'label' => 'Hero Image',
         'name' => 'feat_hero_hero_image',
         'type' => 'image',
         'return_format' => 'array',
         'preview_size' => 'medium',
         'conditional_logic' => [
            [
               [
                  'field' => 'field_feat_hero_media_type',
                  'operator' => '==',
                  'value' => 'image',
               ],
            ],
         ],
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_feat_hero_video',
         'label' => 'Hero Video URL / Embed',
         'name' => 'feat_hero_hero_video',
         'type' => 'textarea',
         'instructions' => 'Paste a YouTube/Vimeo URL or embed code.',
         'conditional_logic' => [
            [
               [
                  'field' => 'field_feat_hero_media_type',
                  'operator' => '==',
                  'value' => 'video',
               ],
            ],
         ],
         'tab' => 'Hero',
      ]
   ];

   // ============================================================
   // TAB: Capabilities Sections
   // ============================================================
   $capabilities_fields = [
      [
         'key' => 'field_feat_cap_label',
         'label' => '— Capabilities Sections —',
         'name' => 'feat_cap_label',
         'type' => 'message',
         'message' => '<strong>Capabilities Sections</strong> — Manage alternating rows of capabilities.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_feat_capabilities_list',
         'label' => 'Capabilities List',
         'name' => 'feat_capabilities_list',
         'type' => 'repeater',
         'tab' => 'Capabilities',
         'sub_fields' => [
            [
               'key' => 'field_feat_cap_heading',
               'label' => 'Heading',
               'name' => 'feat_cap_heading',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_cap_desc',
               'label' => 'Description',
               'name' => 'feat_cap_desc',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_feat_cap_image',
               'label' => 'Feature Image',
               'name' => 'feat_cap_image',
               'type' => 'image',
               'return_format' => 'array',
               'preview_size' => 'medium',
            ],
            [
               'key' => 'field_feat_cap_layout',
               'label' => 'Layout Style',
               'name' => 'feat_cap_layout',
               'type' => 'select',
               'choices' => [
                  'layout-text-left' => 'Text Left, Image Right',
                  'layout-text-right' => 'Image Left, Text Right',
               ],
               'default_value' => 'layout-text-left',
            ],
         ]
      ]
   ];

   // ============================================================
   // TAB: FAQ
   // ============================================================
   $faq_fields = [
      [
         'key' => 'field_feat_faq_label',
         'label' => '— FAQ Section —',
         'name' => 'feat_faq_label',
         'type' => 'message',
         'message' => '<strong>FAQ Section</strong> — Managed questions and answers.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_feat_faq_heading',
         'label' => 'FAQ Heading',
         'name' => 'feat_faq_heading',
         'type' => 'text',
         'default_value' => 'Frequently Asked Questions',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_feat_faq_items',
         'label' => 'FAQ Items',
         'name' => 'feat_faq_items',
         'type' => 'repeater',
         'tab' => 'FAQ',
         'sub_fields' => [
            [
               'key' => 'field_feat_faq_question',
               'label' => 'Question',
               'name' => 'feat_faq_question',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_faq_answer',
               'label' => 'Answer',
               'name' => 'feat_faq_answer',
               'type' => 'textarea',
            ],
         ]
      ]
   ];

   // ============================================================
   // TAB: Comparison Advantage
   // ============================================================
   $comparison_fields = [
      [
         'key' => 'field_feat_show_comparison',
         'label' => 'Show Comparison Section',
         'name' => 'feat_show_comparison',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_feat_comp_engage_heading',
         'label' => 'Comparison Heading',
         'name' => 'feat_comp_engage_heading',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_feat_comp_engage_subheading',
         'label' => 'Comparison Subheading',
         'name' => 'feat_comp_engage_subheading',
         'type' => 'textarea',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_feat_comp_engage_1_title',
         'label' => 'Card 1 Title',
         'name' => 'feat_comp_engage_1_title',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_feat_comp_engage_1_features',
         'label' => 'Card 1 Features',
         'name' => 'feat_comp_engage_1_features',
         'type' => 'repeater',
         'tab' => 'Comparison',
         'sub_fields' => [
            [
               'key' => 'field_feat_comp_engage_1_status',
               'label' => 'Status',
               'name' => 'status',
               'type' => 'select',
               'choices' => [
                  'pos' => 'Positive (Green Check)',
                  'neg' => 'Negative (Red Cross)',
               ],
               'default_value' => 'neg',
            ],
            [
               'key' => 'field_feat_comp_engage_1_text',
               'label' => 'Feature Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ]
      ],
      [
         'key' => 'field_feat_comp_engage_2_title',
         'label' => 'Card 2 Title',
         'name' => 'feat_comp_engage_2_title',
         'type' => 'text',
         'default_value' => 'With GrowReach...',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_feat_comp_engage_2_features',
         'label' => 'Card 2 Features',
         'name' => 'feat_comp_engage_2_features',
         'type' => 'repeater',
         'tab' => 'Comparison',
         'sub_fields' => [
            [
               'key' => 'field_feat_comp_engage_2_status',
               'label' => 'Status',
               'name' => 'status',
               'type' => 'select',
               'choices' => [
                  'pos' => 'Positive (Green Check)',
                  'neg' => 'Negative (Red Cross)',
               ],
               'default_value' => 'pos',
            ],
            [
               'key' => 'field_feat_comp_engage_2_text',
               'label' => 'Feature Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ]
      ],
      [
         'key' => 'field_feat_comp_engage_banner_text',
         'label' => 'Banner Text',
         'name' => 'feat_comp_engage_banner_text',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
   ];

   // ============================================================
   // TAB: Results Stats
   // ============================================================
   $results_stats_fields = [
      [
         'key' => 'field_feat_show_results_stats',
         'label' => 'Show Results Stats Section',
         'name' => 'feat_show_results_stats',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Results',
      ],
      [
         'key' => 'field_feat_results_stats_heading',
         'label' => 'Heading',
         'name' => 'feat_results_stats_heading',
         'type' => 'text',
         'default_value' => 'Proven Results for Creator Targeting',
         'tab' => 'Results',
      ],
      [
         'key' => 'field_feat_results_stats_subheading',
         'label' => 'Subheading',
         'name' => 'feat_results_stats_subheading',
         'type' => 'textarea',
         'default_value' => 'See the measurable impact of strategic creator targeting on your LinkedIn presence.',
         'tab' => 'Results',
      ],
      [
         'key' => 'field_feat_results_stats_items',
         'label' => 'Stats Items',
         'name' => 'feat_results_stats_items',
         'type' => 'repeater',
         'tab' => 'Results',
         'sub_fields' => [
            [
               'key' => 'field_feat_results_stats_title',
               'label' => 'Stat Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_results_stats_desc',
               'label' => 'Stat Description',
               'name' => 'desc',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_feat_results_stats_icon',
               'label' => 'Icon (One Character / svg / html)',
               'name' => 'icon',
               'type' => 'text',
               'instructions' => 'put One Character / svg / html',
            ],
         ]
      ],
   ];

   // ============================================================
   // TAB: Keyword Examples
   // ============================================================
   $keyword_examples_fields = [
      [
         'key' => 'field_feat_show_keyword_examples',
         'label' => 'Show Keyword Examples Section',
         'name' => 'feat_show_keyword_examples',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Examples',
      ],
      [
         'key' => 'field_feat_keyword_examples_heading',
         'label' => 'Heading',
         'name' => 'feat_keyword_examples_heading',
         'type' => 'text',
         'tab' => 'Examples',
      ],
      [
         'key' => 'field_feat_keyword_examples_subheading',
         'label' => 'Subheading',
         'name' => 'feat_keyword_examples_subheading',
         'type' => 'textarea',
         'tab' => 'Examples',
      ],
      [
         'key' => 'field_feat_keyword_examples_items',
         'label' => 'Example Items',
         'name' => 'feat_keyword_examples_items',
         'type' => 'repeater',
         'tab' => 'Examples',
         'sub_fields' => [
            [
               'key' => 'field_feat_keyword_examples_title',
               'label' => 'Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_keyword_examples_keywords',
               'label' => 'Keywords (Comma separated)',
               'name' => 'keywords',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_keyword_examples_roles',
               'label' => 'Target Roles (Comma separated)',
               'name' => 'roles',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_keyword_examples_result',
               'label' => 'Result Text',
               'name' => 'result',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_feat_keyword_examples_theme',
               'label' => 'Color Theme',
               'name' => 'theme',
               'type' => 'select',
               'choices' => [
                  'blue' => 'Blue',
                  'purple' => 'Purple',
                  'orange' => 'Orange',
                  'green' => 'Green',
               ],
               'default_value' => 'blue',
            ],
         ]
      ],
   ];

   // ============================================================
   // TAB: Roles
   // ============================================================
   $roles_fields = [
      [
         'key' => 'field_feat_show_roles',
         'label' => 'Show Roles Section',
         'name' => 'feat_show_roles',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Roles',
      ],
      [
         'key' => 'field_feat_roles_heading',
         'label' => 'Heading',
         'name' => 'feat_roles_heading',
         'type' => 'text',
         'tab' => 'Roles',
      ],
      [
         'key' => 'field_feat_roles_subheading',
         'label' => 'Subheading',
         'name' => 'feat_roles_subheading',
         'type' => 'textarea',
         'tab' => 'Roles',
      ],
      [
         'key' => 'field_feat_roles_items',
         'label' => 'Role Boxes',
         'name' => 'feat_roles_items',
         'type' => 'repeater',
         'tab' => 'Roles',
         'sub_fields' => [
            [
               'key' => 'field_feat_roles_content',
               'label' => 'Box Content',
               'name' => 'content',
               'type' => 'textarea',
            ],
         ]
      ],
      [
         'key' => 'field_feat_roles_footer_text',
         'label' => 'Footer Text',
         'name' => 'feat_roles_footer_text',
         'type' => 'text',
         'tab' => 'Roles',
      ],
   ];

   // ============================================================
   // TAB: Settings
   // ============================================================
   $settings_fields = [
      [
         'key' => 'field_feat_show_clone_button',
         'label' => 'Enable Clone Data Button',
         'name' => 'feat_show_clone_button',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Settings',
         'instructions' => 'Shows a floating button on the front-end to copy all ACF data as JSON.',
      ],
   ];

   // ============================================================
   // TAB: Target
   // ============================================================
   $target_fields = [
      [
         'key' => 'field_feat_show_target',
         'label' => 'Show Target Section',
         'name' => 'feat_show_target',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'Target',
      ],
      [
         'key' => 'field_feat_target_heading',
         'label' => 'Heading',
         'name' => 'feat_target_heading',
         'type' => 'text',
         'tab' => 'Target',
      ],
      [
         'key' => 'field_feat_target_subheading',
         'label' => 'Subheading',
         'name' => 'feat_target_subheading',
         'type' => 'textarea',
         'tab' => 'Target',
      ],
      [
         'key' => 'field_feat_target_items',
         'label' => 'Target Items',
         'name' => 'feat_target_items',
         'type' => 'repeater',
         'tab' => 'Target',
         'sub_fields' => [
            [
               'key' => 'field_feat_target_title',
               'label' => 'Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_feat_target_value_list',
               'label' => 'Value List',
               'name' => 'value_list',
               'type' => 'repeater',
               'sub_fields' => [
                  [
                     'key' => 'field_feat_target_val_label',
                     'label' => 'Label',
                     'name' => 'label',
                     'type' => 'text',
                     'placeholder' => 'e.g. Followers',
                     'wrapper' => ['width' => '30'],
                  ],
                  [
                     'key' => 'field_feat_target_val_text',
                     'label' => 'Value text',
                     'name' => 'text',
                     'type' => 'text',
                     'placeholder' => 'e.g. 100K+ followers',
                     'wrapper' => ['width' => '70'],
                  ],
               ]
            ],
            [
               'key' => 'field_feat_target_theme',
               'label' => 'Theme',
               'name' => 'theme',
               'type' => 'select',
               'choices' => [
                  'purple' => 'Purple',
                  'green' => 'Green',
                  'blue' => 'Blue',
                  'orange' => 'Orange',
               ],
               'default_value' => 'blue',
            ],
         ]
      ],
   ];

   $all_feature_fields = array_merge(
      $hero_fields,
      $capabilities_fields,
      $comparison_fields,
      $results_stats_fields,
      $keyword_examples_fields,
      $roles_fields,
      $target_fields,
      $faq_fields,
      $settings_fields
   );

   acf_add_local_field_group([
      'key' => 'group_features_template',
      'title' => 'Features Template Data',
      'show_in_rest' => true,
      'rest_base' => 'features_fields',
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'page-features.php',
            ],
         ],
      ],
      'menu_order' => 0,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $all_feature_fields,
   ]);

});
