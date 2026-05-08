<?php

/**
 * ACF – Homepage
 * All section fields for template-homepage.php
 */

add_action('acf/init', function () {

   // ============================================================
   // TAB: Hero
   // ============================================================
   $hero_fields = [
      [
         'key' => 'field_hp_hero_label',
         'label' => '— Hero Section —',
         'name' => 'hp_hero_label',
         'type' => 'message',
         'message' => '<strong>Hero Section</strong> — Badge, title, text, CTAs, features, stats, image.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_hero_badge_red',
         'label' => 'Badge Red Text',
         'name' => 'hp_hero_badge_red',
         'type' => 'text',
         'default_value' => 'Cold Outreach Is Dead,',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_badge_green',
         'label' => 'Badge Green Text',
         'name' => 'hp_hero_badge_green',
         'type' => 'text',
         'default_value' => ' Make Leads Come To You!',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_title',
         'label' => 'Title',
         'name' => 'hp_hero_title',
         'type' => 'text',
         'default_value' => 'Turn LinkedIn Comments Into',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_title_highlight',
         'label' => 'Title Highlighted',
         'name' => 'hp_hero_title_highlight',
         'type' => 'text',
         'default_value' => 'Inbound Leads & Connections',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_hero_subtitle',
         'type' => 'textarea',
         'default_value' => 'Engage with your ideal prospects on LinkedIn automatically while you sleep. Generate qualified leads 24/7 through strategic, AI-powered comments on posts from your target creators and keywords - without lifting a finger.',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_cta_primary',
         'label' => 'Primary CTA Target',
         'name' => 'hp_hero_cta_primary',
         'type' => 'text',
         'default_value' => 'Start 14-Day Free Trial',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_cta_secondary',
         'label' => 'Secondary CTA Target',
         'name' => 'hp_hero_cta_secondary',
         'type' => 'text',
         'default_value' => 'Watch Demo',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_features',
         'label' => 'Feature Points',
         'name' => 'hp_hero_features',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_hero_feature_text',
               'label' => 'Feature Text',
               'name' => 'text',
               'type' => 'text',
            ]
         ],
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_stats',
         'label' => 'Stats',
         'name' => 'hp_hero_stats',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_hero_stat_value',
               'label' => 'Value',
               'name' => 'value',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_hero_stat_label',
               'label' => 'Label',
               'name' => 'label',
               'type' => 'text',
            ]
         ],
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_hp_hero_dashboard',
         'label' => 'Dashboard Image',
         'name' => 'hp_hero_dashboard',
         'type' => 'image',
         'return_format' => 'url',
         'tab' => 'Hero',
      ],
   ];

   // ============================================================
   // TAB: Funnel
   // ============================================================
   $funnel_fields = [
      [
         'key' => 'field_hp_funnel_label',
         'label' => '— Funnel Section —',
         'name' => 'hp_funnel_label',
         'type' => 'message',
         'message' => '<strong>Funnel Section</strong>',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_funnel_badge',
         'label' => 'Badge',
         'name' => 'hp_funnel_badge',
         'type' => 'text',
         'tab' => 'Funnel',
      ],
      [
         'key' => 'field_hp_funnel_title',
         'label' => 'Title',
         'name' => 'hp_funnel_title',
         'type' => 'text',
         'tab' => 'Funnel',
      ],
      [
         'key' => 'field_hp_funnel_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_funnel_subtitle',
         'type' => 'textarea',
         'tab' => 'Funnel',
      ],
      [
         'key' => 'field_hp_funnel_cards',
         'label' => 'Funnel Cards',
         'name' => 'hp_funnel_cards',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_funnel_card_stage',
               'label' => 'Stage Text',
               'name' => 'stage',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_funnel_card_desc',
               'label' => 'Description',
               'name' => 'description',
               'type' => 'textarea',
               'rows' => 2,
            ],
            [
               'key' => 'field_hp_funnel_card_value',
               'label' => 'Value',
               'name' => 'value',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_funnel_card_metric',
               'label' => 'Metric Text',
               'name' => 'metric',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_funnel_card_active',
               'label' => 'Is Active / Highlighted Card?',
               'name' => 'is_active',
               'type' => 'true_false',
               'ui' => 1,
            ]
         ],
         'tab' => 'Funnel',
      ],
      [
         'key' => 'field_hp_funnel_footer',
         'label' => 'Footer Text',
         'name' => 'hp_funnel_footer',
         'type' => 'text',
         'tab' => 'Funnel',
      ],
   ];

   // ============================================================
   // TAB: Comparison
   // ============================================================
   $comparison_fields = [
      [
         'key' => 'field_hp_comp_label',
         'label' => '— Comparison Section —',
         'name' => 'hp_comp_label',
         'type' => 'message',
         'message' => '<strong>Comparison Section</strong>',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_comp_badge',
         'label' => 'Badge',
         'name' => 'hp_comp_badge',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_title',
         'label' => 'Title',
         'name' => 'hp_comp_title',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_comp_subtitle',
         'type' => 'textarea',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_left_title',
         'label' => 'Left Card Title',
         'name' => 'hp_comp_left_title',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_left_items',
         'label' => 'Left Card Items',
         'name' => 'hp_comp_left_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_comp_left_item_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ]
         ],
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_right_title',
         'label' => 'Right Card Title',
         'name' => 'hp_comp_right_title',
         'type' => 'text',
         'tab' => 'Comparison',
      ],
      [
         'key' => 'field_hp_comp_right_items',
         'label' => 'Right Card Items',
         'name' => 'hp_comp_right_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_comp_right_item_text',
               'label' => 'Text',
               'name' => 'text',
               'type' => 'text',
            ]
         ],
         'tab' => 'Comparison',
      ],
   ];

   // ============================================================
   // TAB: What It Does
   // ============================================================
   $what_does_fields = [
      [
         'key' => 'field_hp_what_does_label',
         'label' => '— What GrowReach Does —',
         'name' => 'hp_what_does_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_what_does_badge',
         'label' => 'Badge',
         'name' => 'hp_what_does_badge',
         'type' => 'text',
         'tab' => 'What It Does',
      ],
      [
         'key' => 'field_hp_what_does_title',
         'label' => 'Title',
         'name' => 'hp_what_does_title',
         'type' => 'text',
         'tab' => 'What It Does',
      ],
      [
         'key' => 'field_hp_what_does_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_what_does_subtitle',
         'type' => 'textarea',
         'tab' => 'What It Does',
      ],
      [
         'key' => 'field_hp_what_does_img_desktop',
         'label' => 'Workflow Image (Desktop)',
         'name' => 'hp_what_does_img_desktop',
         'type' => 'image',
         'return_format' => 'url',
         'tab' => 'What It Does',
      ],
      [
         'key' => 'field_hp_what_does_img_mobile',
         'label' => 'Workflow Image (Mobile)',
         'name' => 'hp_what_does_img_mobile',
         'type' => 'image',
         'return_format' => 'url',
         'tab' => 'What It Does',
      ],
      [
         'key' => 'field_hp_what_does_steps',
         'label' => 'Steps',
         'name' => 'hp_what_does_steps',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_what_does_step_icon',
               'label' => 'Icon Image',
               'name' => 'icon',
               'type' => 'image',
               'return_format' => 'url',
            ],
            [
               'key' => 'field_hp_what_does_step_title',
               'label' => 'Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_what_does_step_desc',
               'label' => 'Description',
               'name' => 'desc',
               'type' => 'textarea',
               'rows' => 2,
            ]
         ],
         'tab' => 'What It Does',
      ],
   ];

   // ============================================================
   // TAB: How It Works
   // ============================================================
   $how_works_fields = [
      [
         'key' => 'field_hp_how_works_label',
         'label' => '— How GrowReach Works —',
         'name' => 'hp_how_works_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_how_works_badge',
         'label' => 'Badge',
         'name' => 'hp_how_works_badge',
         'type' => 'text',
         'tab' => 'How It Works',
      ],
      [
         'key' => 'field_hp_how_works_title',
         'label' => 'Title',
         'name' => 'hp_how_works_title',
         'type' => 'text',
         'tab' => 'How It Works',
      ],
      [
         'key' => 'field_hp_how_works_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_how_works_subtitle',
         'type' => 'textarea',
         'tab' => 'How It Works',
      ],
      [
         'key' => 'field_hp_how_works_steps',
         'label' => 'Steps',
         'name' => 'hp_how_works_steps',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_how_works_step_badge',
               'label' => 'Badge Label',
               'name' => 'badge',
               'type' => 'text',
               'default_value' => 'Step X',
            ],
            [
               'key' => 'field_hp_how_works_step_img',
               'label' => 'Image',
               'name' => 'image',
               'type' => 'image',
               'return_format' => 'url',
            ],
            [
               'key' => 'field_hp_how_works_step_title',
               'label' => 'Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_how_works_step_desc',
               'label' => 'Description',
               'name' => 'desc',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_hp_how_works_step_size',
               'label' => 'Card Size',
               'name' => 'size',
               'type' => 'select',
               'choices' => [
                  'big' => 'Big Card',
                  'small' => 'Small Card',
               ],
               'default_value' => 'big',
            ]
         ],
         'tab' => 'How It Works',
      ],
   ];

   // ============================================================
   // TAB: Final CTA (Green)
   // ============================================================
   $green_cta_fields = [
      [
         'key' => 'field_hp_green_cta_label',
         'label' => '— Green Final CTA —',
         'name' => 'hp_green_cta_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_green_cta_title',
         'label' => 'Title',
         'name' => 'hp_green_cta_title',
         'type' => 'text',
         'tab' => 'Green CTA',
      ],
      [
         'key' => 'field_hp_green_cta_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_green_cta_subtitle',
         'type' => 'textarea',
         'tab' => 'Green CTA',
      ],
   ];

   // ============================================================
   // TAB: Features Tabs
   // ============================================================
   $features_tabs_fields = [
      [
         'key' => 'field_hp_ftabs_label',
         'label' => '— Features Tabs Slider —',
         'name' => 'hp_ftabs_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_ftabs_badge',
         'label' => 'Badge',
         'name' => 'hp_ftabs_badge',
         'type' => 'text',
         'tab' => 'Features Tabs',
      ],
      [
         'key' => 'field_hp_ftabs_title',
         'label' => 'Title',
         'name' => 'hp_ftabs_title',
         'type' => 'text',
         'tab' => 'Features Tabs',
      ],
      [
         'key' => 'field_hp_ftabs_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_ftabs_subtitle',
         'type' => 'textarea',
         'tab' => 'Features Tabs',
      ],
      [
         'key' => 'field_hp_ftabs_slides',
         'label' => 'Slides',
         'name' => 'hp_ftabs_slides',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_ftabs_slide_name',
               'label' => 'Tab Name',
               'name' => 'tab_name',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_ftabs_slide_title',
               'label' => 'Slide Title',
               'name' => 'title',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_ftabs_slide_desc',
               'label' => 'Slide Description',
               'name' => 'desc',
               'type' => 'textarea',
            ],
            [
               'key' => 'field_hp_ftabs_slide_image',
               'label' => 'Slide Image',
               'name' => 'image',
               'type' => 'image',
               'return_format' => 'url',
            ]
         ],
         'tab' => 'Features Tabs',
      ],
   ];

   // ============================================================
   // TAB: Testimonials
   // ============================================================
   $testi_fields = [
      [
         'key' => 'field_hp_testi_label',
         'label' => '— Testimonials Section —',
         'name' => 'hp_testi_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_testi_badge',
         'label' => 'Badge',
         'name' => 'hp_testi_badge',
         'type' => 'text',
         'tab' => 'Testimonials',
      ],
      [
         'key' => 'field_hp_testi_title',
         'label' => 'Title',
         'name' => 'hp_testi_title',
         'type' => 'text',
         'tab' => 'Testimonials',
      ],
      [
         'key' => 'field_hp_testi_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_testi_subtitle',
         'type' => 'textarea',
         'tab' => 'Testimonials',
      ],
      [
         'key' => 'field_hp_testi_items',
         'label' => 'Testimonial Items',
         'name' => 'hp_testi_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_testi_item_name',
               'label' => 'Name',
               'name' => 'name',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_testi_item_role',
               'label' => 'Role',
               'name' => 'role',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_testi_item_thumb',
               'label' => 'Thumbnail Image',
               'name' => 'thumbnail',
               'type' => 'image',
               'return_format' => 'url',
            ],
            [
               'key' => 'field_hp_testi_item_video',
               'label' => 'Video File URL',
               'name' => 'video_url',
               'type' => 'url',
               'instructions' => 'Paste the complete URL of the .mp4 file to play',
            ]
         ],
         'tab' => 'Testimonials',
      ],
   ];

   // ============================================================
   // TAB: FAQ
   // ============================================================
   $faq_fields = [
      [
         'key' => 'field_hp_faq_label',
         'label' => '— FAQ Section —',
         'name' => 'hp_faq_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_faq_badge',
         'label' => 'Badge',
         'name' => 'hp_faq_badge',
         'type' => 'text',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_hp_faq_title',
         'label' => 'Title',
         'name' => 'hp_faq_title',
         'type' => 'text',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_hp_faq_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_faq_subtitle',
         'type' => 'textarea',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_hp_faq_items',
         'label' => 'FAQ Items',
         'name' => 'hp_faq_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_hp_faq_item_q',
               'label' => 'Question',
               'name' => 'question',
               'type' => 'text',
            ],
            [
               'key' => 'field_hp_faq_item_a',
               'label' => 'Answer',
               'name' => 'answer',
               'type' => 'textarea',
            ]
         ],
         'tab' => 'FAQ',
      ],
   ];

   // ============================================================
   // TAB: Blue CTA
   // ============================================================
   $blue_cta_fields = [
      [
         'key' => 'field_hp_blue_cta_label',
         'label' => '— Blue Bottom CTA —',
         'name' => 'hp_blue_cta_label',
         'type' => 'message',
         'esc_html' => false,
      ],
      [
         'key' => 'field_hp_blue_cta_title',
         'label' => 'Title',
         'name' => 'hp_blue_cta_title',
         'type' => 'text',
         'tab' => 'Blue CTA',
      ],
      [
         'key' => 'field_hp_blue_cta_subtitle',
         'label' => 'Subtitle',
         'name' => 'hp_blue_cta_subtitle',
         'type' => 'textarea',
         'tab' => 'Blue CTA',
      ],
   ];

   // ============================================================
   // MERGE ALL FIELDS
   // ============================================================
   $all_fields = array_merge(
      $hero_fields,
      $funnel_fields,
      $comparison_fields,
      $what_does_fields,
      $how_works_fields,
      $green_cta_fields,
      $features_tabs_fields,
      $testi_fields,
      $faq_fields,
      $blue_cta_fields
   );

   acf_add_local_field_group([
      'key' => 'group_homepage',
      'title' => 'Homepage Layout — Sections',
      'show_in_rest' => true,
      'location' => [
         [
            [
               'param' => 'page_template',
               'operator' => '==',
               'value' => 'template-homepage.php',
            ],
         ],
      ],
      'menu_order' => 0,
      'position' => 'normal',
      'style' => 'default',
      'label_placement' => 'top',
      'instruction_placement' => 'label',
      'fields' => $all_fields,
   ]);
});
