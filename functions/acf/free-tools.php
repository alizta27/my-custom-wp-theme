<?php

/**
 * ACF – Free Tools Page
 * All section fields for page-free-tools.php
 *
 * @function acf_add_local_field_group() Provided by ACF plugin — not defined in theme
 */

add_action('acf/init', function () {

   // ============================================================
   // TAB: Hero
   // ============================================================
   $hero_fields = [
      [
         'key' => 'field_ft_hero_label',
         'label' => '— Hero Section —',
         'name' => 'ft_hero_label',
         'type' => 'message',
         'message' => '<strong>Hero Section</strong> — Badge, title, subtitle, stats &amp; image.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_hero_badge',
         'label' => 'Badge',
         'name' => 'ft_hero_badge',
         'type' => 'text',
         'placeholder' => 'e.g. 100% Free Tool',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_title',
         'label' => 'Title',
         'name' => 'ft_hero_title',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_subtitle',
         'label' => 'Subtitle',
         'name' => 'ft_hero_subtitle',
         'type' => 'textarea',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_stat_1_value',
         'label' => 'Stat 1 Value',
         'name' => 'ft_hero_stat_1_value',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_stat_1_label',
         'label' => 'Stat 1 Label',
         'name' => 'ft_hero_stat_1_label',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_stat_2_value',
         'label' => 'Stat 2 Value',
         'name' => 'ft_hero_stat_2_value',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_stat_2_label',
         'label' => 'Stat 2 Label',
         'name' => 'ft_hero_stat_2_label',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ft_hero_image',
         'label' => 'Image',
         'name' => 'ft_hero_image',
         'type' => 'image',
         'return_format' => 'array',
         'preview_size' => 'medium',
         'tab' => 'Hero',
      ],
   ];

   // ============================================================
   // TAB: Free Tool HTML (for embedding the actual tool UI)
   // ============================================================
   $free_tool_html_fields = [
      [
         'key' => 'field_ft_free_tool_html',
         'label' => '— Free Tool HTML —',
         'name' => 'ft_free_tool_html',
         'type' => 'textarea',
         'message' => '<strong>Free Tool HTML</strong> — Embed the actual tool UI.',
         'esc_html' => false,
      ],
   ];



   // ============================================================
   // TAB: Features
   // ============================================================
   $features_fields = [
      [
         'key' => 'field_ft_features_label',
         'label' => '— Features Section —',
         'name' => 'ft_features_label',
         'type' => 'message',
         'message' => '<strong>Features Section</strong> — Section heading, description &amp; feature cards.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_features_heading',
         'label' => 'Section Heading',
         'name' => 'ft_features_heading',
         'type' => 'text',
         'tab' => 'Features',
      ],
      [
         'key' => 'field_ft_features_description',
         'label' => 'Section Description',
         'name' => 'ft_features_description',
         'type' => 'textarea',
         'tab' => 'Features',
      ],
      [
         'key' => 'field_ft_features_cards',
         'label' => 'Feature Cards',
         'name' => 'ft_features_cards',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_ft_features_icon',
               'label' => 'Icon (emoji)',
               'name' => 'ft_features_icon',
               'type' => 'text',
               'placeholder' => '✨',
            ],
            [
               'key' => 'field_ft_features_card_title',
               'label' => 'Card Title',
               'name' => 'ft_features_card_title',
               'type' => 'text',
            ],
            [
               'key' => 'field_ft_features_card_desc',
               'label' => 'Card Description',
               'name' => 'ft_features_card_desc',
               'type' => 'textarea',
            ],
         ],
         'tab' => 'Features',
      ],
   ];

   // ============================================================
   // TAB: Guides
   // ============================================================
   $guides_fields = [
      [
         'key' => 'field_ft_guide_label',
         'label' => '— Guides Section —',
         'name' => 'ft_guide_label',
         'type' => 'message',
         'message' => '<strong>Guides Section</strong> — Guide sections with image, heading &amp; content blocks.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_guide_sections',
         'label' => 'Guide Sections',
         'name' => 'ft_guide_sections',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_ft_guide_heading',
               'label' => 'Section Heading',
               'name' => 'ft_guide_heading',
               'type' => 'text',
            ],
            [
               'key' => 'field_ft_guide_image',
               'label' => 'Image',
               'name' => 'ft_guide_image',
               'type' => 'image',
               'return_format' => 'array',
               'preview_size' => 'medium',
            ],
            [
               'key' => 'field_ft_guide_image_alt',
               'label' => 'Image Alt Text',
               'name' => 'ft_guide_image_alt',
               'type' => 'text',
            ],
            [
               'key' => 'field_ft_guide_content',
               'label' => 'Content Blocks',
               'name' => 'ft_guide_content',
               'type' => 'repeater',
               'sub_fields' => [
                  [
                     'key' => 'field_ft_guide_block_heading',
                     'label' => 'Block Heading',
                     'name' => 'ft_guide_block_heading',
                     'type' => 'text',
                  ],
                  [
                     'key' => 'field_ft_guide_block_text',
                     'label' => 'Block Text',
                     'name' => 'ft_guide_block_text',
                     'type' => 'textarea',
                  ],
               ],
            ],
         ],
         'tab' => 'Guides',
      ],
   ];

   // ============================================================
   // TAB: FAQ
   // ============================================================
   $faq_fields = [
      [
         'key' => 'field_ft_faq_label',
         'label' => '— FAQ Section —',
         'name' => 'ft_faq_label',
         'type' => 'message',
         'message' => '<strong>FAQ Section</strong> — Section heading &amp; FAQ items.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_faq_heading',
         'label' => 'Section Heading',
         'name' => 'ft_faq_heading',
         'type' => 'text',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_ft_faq_items',
         'label' => 'FAQ Items',
         'name' => 'ft_faq_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_ft_faq_question',
               'label' => 'Question',
               'name' => 'ft_faq_question',
               'type' => 'text',
            ],
            [
               'key' => 'field_ft_faq_answer',
               'label' => 'Answer',
               'name' => 'ft_faq_answer',
               'type' => 'textarea',
            ],
         ],
         'tab' => 'FAQ',
      ],
   ];



   // ============================================================
   // TAB: Comparison Cards
   // ============================================================
   $comparison_fields = [
      [
         'key' => 'field_comp_cards_label',
         'label' => '— Comparison Cards —',
         'name' => 'comp_cards_label',
         'type' => 'message',
         'message' => '<strong>Comparison Cards</strong> — Side-by-side feature comparison lists for the Comparison page.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_comp_heading',
         'label' => 'Comparison Heading',
         'name' => 'comp_heading',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_subheading',
         'label' => 'Comparison Subheading',
         'name' => 'comp_subheading',
         'type' => 'textarea',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_1_title',
         'label' => 'Card 1 Title',
         'name' => 'comp_1_title',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_1_price',
         'label' => 'Card 1 Price',
         'name' => 'comp_1_price',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_1_price_desc',
         'label' => 'Card 1 Price Description',
         'name' => 'comp_1_price_desc',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_2_badge',
         'label' => 'Card 2 Badge',
         'name' => 'comp_2_badge',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_2_title',
         'label' => 'Card 2 Title',
         'name' => 'comp_2_title',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_2_price',
         'label' => 'Card 2 Price',
         'name' => 'comp_2_price',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_2_price_desc',
         'label' => 'Card 2 Price Description',
         'name' => 'comp_2_price_desc',
         'type' => 'text',
         'tab' => 'Comparison Cards',
      ],
      [
         'key' => 'field_ft_comp_1_features',
         'label' => 'Card 1 Features (Other)',
         'name' => 'comp_1_features',
         'type' => 'repeater',
         'tab' => 'Comparison Cards',
         'sub_fields' => [
            [
               'key' => 'field_comp_1_status',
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
               'key' => 'field_comp_1_icon',
               'label' => 'Custom Icon',
               'name' => 'icon',
               'type' => 'textarea',
               'instructions' => 'Optional: Paste raw HTML/SVG to override the default check or cross.',
            ],
            [
               'key' => 'field_comp_1_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ],
      ],
      [
         'key' => 'field_ft_comp_2_features',
         'label' => 'Card 2 Features (GrowReach)',
         'name' => 'comp_2_features',
         'type' => 'repeater',
         'tab' => 'Comparison Cards',
         'sub_fields' => [
            [
               'key' => 'field_comp_2_status',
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
               'key' => 'field_comp_2_icon',
               'label' => 'Custom Icon',
               'name' => 'icon',
               'type' => 'textarea',
               'instructions' => 'Optional: Paste raw HTML/SVG to override the default check or cross.',
            ],
            [
               'key' => 'field_comp_2_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ],
      ],
   ];

   // ============================================================
   // TAB: Detailed Feature Table
   // ============================================================
   $comparison_table_fields = [
      [
         'key' => 'field_comp_table_label',
         'label' => '— Detailed Feature Table —',
         'name' => 'comp_table_label',
         'type' => 'message',
         'message' => '<strong>Detailed Feature Table</strong> — Large feature comparison matrix.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_table_heading',
         'label' => 'Section Heading',
         'name' => 'comp_table_heading',
         'type' => 'text',
         'tab' => 'Feature Table',
      ],
      [
         'key' => 'field_ft_table_subheading',
         'label' => 'Section Subheading',
         'name' => 'comp_table_subheading',
         'type' => 'textarea',
         'tab' => 'Feature Table',
      ],
      [
         'key' => 'field_ft_table_col1_header',
         'label' => 'Column 1 Header (Your Brand)',
         'name' => 'comp_table_col1_header',
         'type' => 'text',
         'tab' => 'Feature Table',
      ],
      [
         'key' => 'field_ft_table_col1_is_brand',
         'label' => 'Show Brand Logo Next to Col 1 Header?',
         'name' => 'comp_table_col1_is_brand',
         'type' => 'true_false',
         'message' => 'Yes, show logo',
         'default_value' => 1,
         'tab' => 'Feature Table',
      ],
      [
         'key' => 'field_ft_table_col2_header',
         'label' => 'Column 2 Header (Competitor)',
         'name' => 'comp_table_col2_header',
         'type' => 'text',
         'tab' => 'Feature Table',
      ],
      [
         'key' => 'field_ft_table_rows',
         'label' => 'Table Data Rows',
         'name' => 'comp_table_rows',
         'type' => 'repeater',
         'tab' => 'Feature Table',
         'layout' => 'table',
         'sub_fields' => [
            [
               'key' => 'field_ft_table_feature_name',
               'label' => 'Feature Name',
               'name' => 'feature_name',
               'type' => 'text',
            ],
            [
               'key' => 'field_ft_table_col1_status',
               'label' => 'Col 1 Status',
               'name' => 'col1_status',
               'type' => 'select',
               'choices' => [
                  'pos' => 'Positive (Check)',
                  'neg' => 'Negative (Cross)',
               ],
               'default_value' => 'pos',
            ],
            [
               'key' => 'field_ft_table_col1_text_badge',
               'label' => 'Col 1 Subtext (Optional)',
               'name' => 'col1_text_badge',
               'type' => 'text',
               'placeholder' => 'e.g. AI POWERED',
            ],
            [
               'key' => 'field_ft_table_col2_status',
               'label' => 'Col 2 Status',
               'name' => 'col2_status',
               'type' => 'select',
               'choices' => [
                  'pos' => 'Positive (Check)',
                  'neg' => 'Negative (Cross)',
               ],
               'default_value' => 'neg',
            ],
            [
               'key' => 'field_ft_table_col2_text_badge',
               'label' => 'Col 2 Subtext (Optional)',
               'name' => 'col2_text_badge',
               'type' => 'text',
               'placeholder' => 'e.g. NOT AVAILABLE',
            ],
         ],
      ],
   ];

   // ============================================================
   // TAB: Engagement Advantage
   // ============================================================
   $comparison_advantage_fields = [
      [
         'key' => 'field_comp_adv_label',
         'label' => '— Engagement Advantage —',
         'name' => 'comp_adv_label',
         'type' => 'message',
         'message' => '<strong>Engagement Advantage</strong> — Outline cards section without pricing.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ft_engage_heading',
         'label' => 'Section Heading',
         'name' => 'comp_engage_heading',
         'type' => 'text',
         'tab' => 'Engagement Advantage',
      ],
      [
         'key' => 'field_ft_engage_subheading',
         'label' => 'Section Subheading',
         'name' => 'comp_engage_subheading',
         'type' => 'textarea',
         'tab' => 'Engagement Advantage',
      ],
      [
         'key' => 'field_ft_engage_1_title',
         'label' => 'Card 1 Title (Competitor)',
         'name' => 'comp_engage_1_title',
         'type' => 'text',
         'tab' => 'Engagement Advantage',
      ],
      [
         'key' => 'field_ft_engage_1_features',
         'label' => 'Card 1 Features',
         'name' => 'comp_engage_1_features',
         'type' => 'repeater',
         'tab' => 'Engagement Advantage',
         'sub_fields' => [
            [
               'key' => 'field_comp_adv_1_status',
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
               'key' => 'field_comp_adv_1_icon',
               'label' => 'Custom Icon',
               'name' => 'icon',
               'type' => 'textarea',
               'placeholder' => '<svg>...</svg>',
            ],
            [
               'key' => 'field_comp_adv_1_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ],
      ],
      [
         'key' => 'field_ft_engage_2_title',
         'label' => 'Card 2 Title (Brand)',
         'name' => 'comp_engage_2_title',
         'type' => 'text',
         'tab' => 'Engagement Advantage',
      ],
      [
         'key' => 'field_ft_engage_2_features',
         'label' => 'Card 2 Features',
         'name' => 'comp_engage_2_features',
         'type' => 'repeater',
         'tab' => 'Engagement Advantage',
         'sub_fields' => [
            [
               'key' => 'field_comp_adv_2_status',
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
               'key' => 'field_comp_adv_2_icon',
               'label' => 'Custom Icon',
               'name' => 'icon',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_comp_adv_2_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ],
         ],
      ],
      [
         'key' => 'field_ft_engage_banner_text',
         'label' => 'Bottom Banner Text',
         'name' => 'comp_engage_banner_text',
         'type' => 'text',
         'tab' => 'Engagement Advantage',
      ],
   ];

   // ============================================================
   // ============================================================
   // HELPER: PREFIX RENAMER FOR CLONING SHARED ARRAYS
   // ============================================================
   if (!function_exists('acf_rename_prefix')) {
      function acf_rename_prefix($fields, $old_prefix, $new_prefix) {
         $result = [];
         foreach ($fields as $field) {
            if (isset($field['key'])) $field['key'] = str_replace($old_prefix, $new_prefix, $field['key']);
            if (isset($field['name'])) $field['name'] = str_replace($old_prefix, $new_prefix, $field['name']);
            if (isset($field['sub_fields'])) {
               $field['sub_fields'] = acf_rename_prefix($field['sub_fields'], $old_prefix, $new_prefix);
            }
            $result[] = $field;
         }
         return $result;
      }
   }

   // 1. SHARED FIELDS (Hero, Features, Guides, FAQ)
   // ============================================================
   $shared_fields = array_merge(
      $hero_fields,
      $features_fields,
      $guides_fields,
      $faq_fields
   );

   acf_add_local_field_group([
      'key' => 'group_ft_shared',
      'title' => 'Free Tools – Shared Sections',
      'show_in_rest' => true,
      'rest_base' => 'ft_shared_fields',
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'page-free-tools.php',
            ],
         ],
      ],
      'menu_order' => 0,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $shared_fields,
   ]);

   // ============================================================
   // 1.5 COMPARISON PAGE (All fields compiled into one ordered group)
   // ============================================================
   $comp_hero_fields = acf_rename_prefix($hero_fields, 'ft_', 'comp_');
   $comp_features_fields = acf_rename_prefix($features_fields, 'ft_', 'comp_');
   $comp_guides_fields = acf_rename_prefix($guides_fields, 'ft_', 'comp_');
   $comp_faq_fields = acf_rename_prefix($faq_fields, 'ft_', 'comp_');
   
   // We merge everything in the precise visual order of the Comparison template
   $comp_all_fields = array_merge(
      $comp_hero_fields,              // 1. Hero
      $comparison_table_fields,       // 2. Detailed Feature Table
      $comparison_fields,             // 3. More Features, Better Value
      $comparison_advantage_fields,   // 4. The Engagement Advantage
      $comp_features_fields,          // 5. Why Switch to GrowReach?
      $comp_guides_fields,            // 6. Guides
      $comp_faq_fields                // 7. FAQ
   );

   acf_add_local_field_group([
      'key' => 'group_comp_all',
      'title' => 'Comparison Page Content',
      'show_in_rest' => true,
      'rest_base' => 'comp_all_fields',
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'page-comparison.php',
            ],
         ],
      ],
      'menu_order' => 0,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $comp_all_fields,
   ]);

   // ============================================================
   // 2. FREE TOOL HTML (Only for Free Tools template)
   // ============================================================
   acf_add_local_field_group([
      'key' => 'group_ft_html',
      'title' => 'Free Tools – HTML Embed',
      'show_in_rest' => true,
      'rest_base' => 'ft_html_field',
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'page-free-tools.php',
            ],
         ],
      ],
      'menu_order' => 1,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $free_tool_html_fields,
   ]);

   // ============================================================
   // NEW ACF GROUP: FREE TOOLS DIRECTORY
   // ============================================================
   $dir_hero_fields = [
      [
         'key' => 'field_ftd_hero_label',
         'label' => '— Hero Section —',
         'name' => 'ftd_hero_label',
         'type' => 'message',
         'message' => '<strong>Hero Section</strong> — Badge, title, and subtitle.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ftd_hero_badge',
         'label' => 'Badge',
         'name' => 'ftd_hero_badge',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ftd_hero_title',
         'label' => 'Title',
         'name' => 'ftd_hero_title',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_ftd_hero_subtitle',
         'label' => 'Subtitle',
         'name' => 'ftd_hero_subtitle',
         'type' => 'textarea',
         'tab' => 'Hero',
      ],
   ];

   $dir_info_fields = [
      [
         'key' => 'field_ftd_info_label',
         'label' => '— Info Blocks Section —',
         'name' => 'ftd_info_label',
         'type' => 'message',
         'message' => '<strong>What If Section</strong> — Info blocks.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ftd_info_heading',
         'label' => 'Info Section Heading',
         'name' => 'ftd_info_heading',
         'type' => 'text',
         'tab' => 'Info Blocks',
      ],
      [
         'key' => 'field_ftd_info_blocks',
         'label' => 'Info Blocks',
         'name' => 'ftd_info_blocks',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_ftd_info_icon',
               'label' => 'Icon (emoji)',
               'name' => 'icon',
               'type' => 'text',
               'placeholder' => '⏳',
            ],
            [
               'key' => 'field_ftd_info_title',
               'label' => 'Card Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_ftd_info_desc',
               'label' => 'Card Description',
               'name' => 'description',
               'type' => 'textarea',
            ],
         ],
         'tab' => 'Info Blocks',
      ],
   ];

   $dir_faq_fields = [
      [
         'key' => 'field_ftd_faq_label',
         'label' => '— FAQ Section —',
         'name' => 'ftd_faq_label',
         'type' => 'message',
         'message' => '<strong>FAQ Section</strong>',
         'esc_html' => false,
      ],
      [
         'key' => 'field_ftd_faq_heading',
         'label' => 'FAQ Heading',
         'name' => 'ftd_faq_heading',
         'type' => 'text',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_ftd_faqs',
         'label' => 'FAQs',
         'name' => 'ftd_faqs',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_ftd_faq_question',
               'label' => 'Question',
               'name' => 'question',
               'type' => 'text',
            ],
            [
               'key' => 'field_ftd_faq_answer',
               'label' => 'Answer',
               'name' => 'answer',
               'type' => 'textarea',
            ],
         ],
         'tab' => 'FAQ',
      ],
   ];

   $all_dir_fields = array_merge($dir_hero_fields, $dir_info_fields, $dir_faq_fields);

   acf_add_local_field_group([
      'key' => 'group_ft_directory',
      'title' => 'Free Tools Directory – Page Sections',
      'show_in_rest' => true,
      'rest_base' => 'ftd_fields',
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'template-free-tools-directory.php',
            ],
         ],
      ],
      'menu_order' => 0,
      'position' => 'acf_after_title',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $all_dir_fields,
   ]);
});
