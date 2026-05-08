<?php

/**
 * ACF Block – Article Section
 * Registers the article-section block + its nested field group
 */

// ─────────────────────────────────────────────
// ENQUEUE EDITOR STYLES
// ─────────────────────────────────────────────
add_action('enqueue_block_editor_assets', function () {
   wp_enqueue_style(
      'gr-article-block-editor',
      get_template_directory_uri() . '/assets/css/article-block-editor.css',
      [],
      '1.0'
   );
});

add_action('acf/init', function () {

   // ============================================================
   // REGISTER BLOCK
   // ============================================================
   acf_register_block_type([
      'name'            => 'article-section',
      'title'           => 'Article Section',
      'description'     => 'Article body section — h2 header + flexible content items (text, image, table)',
      'render_template' => 'blocks/article-section/block.php',
      'mode'            => 'preview',
      'icon'            => [
         'foreground' => '#1e3a5f',
         'src'        => 'editor-ul',
      ],
      'keywords' => ['section', 'article', 'heading', 'content'],
      'post_type' => ['post'],
      'supports' => [
         'align' => false,
         'mode'  => false,
      ],
   ]);

   // ============================================================
   // BLOCK FIELDS — nested field group
   // ============================================================
   $content_items_fields = [
      [
         'key'   => 'field_sp_item_type',
         'label' => 'Item Type',
         'name'  => 'item_type',
         'type'  => 'select',
         'choices' => [
            'text'  => 'Text Block',
            'image' => 'Image',
            'table' => 'Table',
         ],
         'default_value' => 'text',
      ],

      // ── TEXT ITEM ──────────────────────────────────
      [
         'key'               => 'field_sp_text_heading',
         'label'             => 'Sub-section Heading',
         'name'              => 'text_heading',
         'type'              => 'text',
         'placeholder'       => 'Optional h3 heading',
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'text',
               ],
            ],
         ],
      ],
      [
         'key'               => 'field_sp_text_id',
         'label'             => 'Sub-section ID (anchor)',
         'name'              => 'text_id',
         'type'              => 'text',
         'placeholder'       => 'e.g. anti-automation',
         'instructions'      => 'Slug for deep-linking. Auto-derived from heading if left blank.',
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'text',
               ],
            ],
         ],
      ],
      [
         'key'               => 'field_sp_text_content',
         'label'             => 'Content',
         'name'              => 'text_content',
         'type'              => 'wysiwyg',
         'tabs'              => 'all',
         'toolbar'           => 'full',
         'media_upload'      => 1,
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'text',
               ],
            ],
         ],
      ],

      // ── IMAGE ITEM ─────────────────────────────────
      [
         'key'               => 'field_sp_image',
         'label'             => 'Image',
         'name'              => 'image',
         'type'              => 'text',
         'instructions'       => 'Paste the full image URL here (e.g. https://images.unsplash.com/...). The field saves the raw URL so it works with AI-generated content via the REST API without needing a WordPress attachment ID.',
         'placeholder'       => 'https://images.unsplash.com/...',
      ],
      [
         'key'               => 'field_sp_image_alt',
         'label'             => 'Alt Text',
         'name'              => 'image_alt',
         'type'              => 'text',
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'image',
               ],
            ],
         ],
      ],
      [
         'key'               => 'field_sp_image_caption',
         'label'             => 'Caption',
         'name'              => 'image_caption',
         'type'              => 'text',
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'image',
               ],
            ],
         ],
      ],

      // ── TABLE ITEM ────────────────────────────────
      [
         'key'               => 'field_sp_table_rows',
         'label'             => 'Rows',
         'name'              => 'table_rows',
         'type'              => 'repeater',
         'button_label'      => 'Add Row',
         'sub_fields'        => [
            [
               'key'   => 'field_sp_row_items',
               'label' => 'Row Items',
               'name'  => 'row_items',
               'type'  => 'repeater',
               'button_label' => 'Add Cell',
               'sub_fields' => [
                  [
                     'key'        => 'field_sp_row_item_content',
                     'label'      => 'Cell',
                     'name'       => 'item_content',
                     'type'       => 'wysiwyg',
                     'tabs'       => 'all',
                     'toolbar'    => 'full',
                     'media_upload' => 0,
                  ],
               ],
            ],
         ],
         'conditional_logic' => [
            [
               [
                  'field'    => 'field_sp_item_type',
                  'operator' => '==',
                  'value'    => 'table',
               ],
            ],
         ],
      ],
   ];

   $block_fields = [
      [
         'key'   => 'field_sp_section_heading',
         'label' => 'Section Heading',
         'name'  => 'section_heading',
         'type'  => 'text',
         'placeholder' => 'e.g. Why LinkedIn Cold Outreach Is Getting Harder in 2026',
      ],
      [
         'key'          => 'field_sp_section_id',
         'label'        => 'Section ID (anchor)',
         'name'         => 'section_id',
         'type'         => 'text',
         'placeholder'  => 'e.g. harder',
         'instructions' => 'Slug for deep-linking. Auto-derived from heading if left blank.',
      ],
      [
         'key'        => 'field_sp_content_items',
         'label'      => 'Content Items',
         'name'       => 'content_items',
         'type'       => 'repeater',
         'sub_fields' => $content_items_fields,
         'layout'     => 'block',
      ],
   ];

   acf_add_local_field_group([
      'key'      => 'group_article_section_block',
      'title'    => 'Article Section',
      'fields'   => $block_fields,
      'location' => [
         [
            [
               'param'    => 'block',
               'operator' => '==',
               'value'    => 'acf/article-section',
            ],
         ],
      ],
   ]);
});