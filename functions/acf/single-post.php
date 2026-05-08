<?php

/**
 * ACF – Single Post
 * All section fields for single.php
 */

add_action('acf/init', function () {

   // ============================================================
   // TAB: Hero Section
   // ============================================================
   $hero_fields = [
      [
         'key' => 'field_sp_hero_label',
         'label' => '— Hero Section —',
         'name' => 'sp_hero_label',
         'type' => 'message',
         'message' => '<strong>Hero Section</strong> — Badge, short description, highlights title &amp; content.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_sp_hero_badge',
         'label' => 'Badge',
         'name' => 'hero_badge',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_sp_hero_short_desc',
         'label' => 'Short Description',
         'name' => 'hero_short_desc',
         'type' => 'textarea',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_sp_post_highlights_title',
         'label' => 'Highlights Title',
         'name' => 'post_highlights_title',
         'type' => 'text',
         'tab' => 'Hero',
      ],
      [
         'key' => 'field_sp_post_highlights_content',
         'label' => 'Highlights Content',
         'name' => 'post_highlights_content',
         'type' => 'textarea',
         'tab' => 'Hero',
      ],
   ];

   // ============================================================
   // TAB: FAQ Section
   // ============================================================
   $faq_fields = [
      [
         'key' => 'field_sp_faq_label',
         'label' => '— FAQ Section —',
         'name' => 'sp_faq_label',
         'type' => 'message',
         'message' => '<strong>FAQ Section</strong> — Toggle to enable/disable, set title and FAQ items.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_sp_faq_enable',
         'label' => 'Enable FAQ Section?',
         'name' => 'faq_enable',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_sp_faq_title',
         'label' => 'Section Title',
         'name' => 'faq_title',
         'type' => 'text',
         'default_value' => 'Frequently Asked Questions',
         'tab' => 'FAQ',
      ],
      [
         'key' => 'field_sp_faq_items',
         'label' => 'FAQ Items',
         'name' => 'faq_items',
         'type' => 'repeater',
         'sub_fields' => [
            [
               'key' => 'field_sp_faq_question',
               'label' => 'Question',
               'name' => 'question',
               'type' => 'text',
            ],
            [
               'key' => 'field_sp_faq_answer',
               'label' => 'Answer',
               'name' => 'answer',
               'type' => 'textarea',
            ],
         ],
         'tab' => 'FAQ',
      ],
   ];

   // ============================================================
   // TAB: CTA Section
   // ============================================================
   $cta_fields = [
      [
         'key' => 'field_sp_cta_label',
         'label' => '— CTA Section —',
         'name' => 'sp_cta_label',
         'type' => 'message',
         'message' => '<strong>CTA Section</strong> — Toggle to enable/disable, set title, subtitle and buttons.',
         'esc_html' => false,
      ],
      [
         'key' => 'field_sp_cta_enable',
         'label' => 'Enable CTA Section?',
         'name' => 'cta_enable',
         'type' => 'true_false',
         'ui' => 1,
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_title',
         'label' => 'Title',
         'name' => 'cta_title',
         'type' => 'text',
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_subtitle',
         'label' => 'Subtitle',
         'name' => 'cta_subtitle',
         'type' => 'textarea',
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_primary_text',
         'label' => 'Primary Button Text',
         'name' => 'cta_primary_text',
         'type' => 'text',
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_primary_url',
         'label' => 'Primary Button URL',
         'name' => 'cta_primary_url',
         'type' => 'text',
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_secondary_text',
         'label' => 'Secondary Button Text',
         'name' => 'cta_secondary_text',
         'type' => 'text',
         'tab' => 'CTA',
      ],
      [
         'key' => 'field_sp_cta_secondary_url',
         'label' => 'Secondary Button URL',
         'name' => 'cta_secondary_url',
         'type' => 'text',
         'tab' => 'CTA',
      ],
   ];

   // ============================================================
   // MERGE ALL FIELDS
   // ============================================================
   $all_fields = array_merge($hero_fields, $faq_fields, $cta_fields);

   acf_add_local_field_group([
      'key' => 'group_single_post',
      'title' => 'Single Post – All Sections',
      'show_in_rest' => true,
      'location' => [
         [
            [
               'param' => 'post_type',
               'operator' => '==',
               'value' => 'post',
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