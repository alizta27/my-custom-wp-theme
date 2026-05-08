<?php

/**
 * Article Section Blocks Converter
 * Converts the JSON blocks[] array into WordPress block comment HTML for post_content.
 * Include this in your integration layer before sending to the REST API.
 *
 * Generates the exact format WordPress produces when saving an acf/article-section block:
 *   <!-- wp:acf/article-section {"name":"acf/article-section","data":{...},"mode":"preview"} -->
 *   <!-- /wp:acf/article-section -->
 *
 * The inner HTML is empty — the block template (blocks/article-section/block.php)
 * handles rendering via get_field() when the post is viewed.
 */

class Article_Section_Blocks
{

    /**
     * Short field names (what goes in the block data{} keys).
     * These are the ACF field [name] values — the [key] values have a
     * "field_sp_" prefix that must be stripped for the data object.
     */
    private const KEY_SECTION_HEADING   = 'section_heading';
    private const KEY_SECTION_ID        = 'section_id';
    private const KEY_CONTENT_ITEMS     = 'content_items';
    private const KEY_ITEM_TYPE         = 'item_type';
    private const KEY_TEXT_HEADING      = 'text_heading';
    private const KEY_TEXT_ID           = 'text_id';
    private const KEY_TEXT_CONTENT      = 'text_content';
    private const KEY_IMAGE             = 'image';
    private const KEY_IMAGE_ALT         = 'image_alt';
    private const KEY_IMAGE_CAPTION     = 'image_caption';
    private const KEY_TABLE_ROWS        = 'table_rows';
    private const KEY_ROW_ITEMS        = 'row_items';
    private const KEY_ROW_ITEM_CONTENT = 'item_content';

    /**
     * Maps short field names to their full ACF field keys.
     * The data{} object uses short names; the _ref keys must use
     * the full ACF field keys so ACF can resolve them.
     */
    private const BLOCK_KEY_MAP = [
        'section_heading'   => 'field_sp_section_heading',
        'section_id'        => 'field_sp_section_id',
        'content_items'    => 'field_sp_content_items',
        'item_type'        => 'field_sp_item_type',
        'text_heading'     => 'field_sp_text_heading',
        'text_id'          => 'field_sp_text_id',
        'text_content'     => 'field_sp_text_content',
        'image'            => 'field_sp_image',
        'image_alt'        => 'field_sp_image_alt',
        'image_caption'    => 'field_sp_image_caption',
        'table_rows'       => 'field_sp_table_rows',
        'row_items'        => 'field_sp_row_items',
        'item_content'     => 'field_sp_row_item_content',
    ];

    /**
     * Maps meta field names (used in JSON payload) to ACF field keys.
     * Payload names come from article-payload-sample.json's _meta_fields list.
     * ACF field keys come from functions/acf/single-post.php.
     */
    private const META_KEY_MAP = [
        'hero_badge'              => 'field_sp_hero_badge',
        'hero_short_desc'         => 'field_sp_hero_short_desc',
        'post_highlights_title'   => 'field_sp_post_highlights_title',
        'post_highlights_content' => 'field_sp_post_highlights_content',
        'faq_enable'             => 'field_sp_faq_enable',
        'faq_title'              => 'field_sp_faq_title',
        'faq_items'              => 'field_sp_faq_items',
        'cta_enable'             => 'field_sp_cta_enable',
        'cta_title'              => 'field_sp_cta_title',
        'cta_subtitle'           => 'field_sp_cta_subtitle',
        'cta_primary_text'       => 'field_sp_cta_primary_text',
        'cta_primary_url'        => 'field_sp_cta_primary_url',
        'cta_secondary_text'     => 'field_sp_cta_secondary_text',
        'cta_secondary_url'      => 'field_sp_cta_secondary_url',
    ];

    /**
     * Convert blocks array to block comment HTML.
     *
     * @param array $blocks Array of block objects from the JSON payload.
     * @return string Block HTML ready for post_content.
     */
    public static function to_block_html(array $blocks): string
    {
        $html = '';
        foreach ($blocks as $block) {
            $html .= self::render_block($block);
        }
        return $html;
    }

    /**
     * Build the full REST API payload from the JSON input.
     * Call this on the JSON payload before POSTing to wp/v2/posts.
     *
     * @param array $payload The full JSON payload with 'blocks' key.
     * @return array Payload ready for wp_remote_post / WP_REST_Request.
     */
    public static function build_rest_payload(array $payload): array
    {
        // Accept both 'blocks' (legacy) and 'article_sections' (new canonical key)
        $blocks = $payload['article_sections'] ?? $payload['blocks'] ?? [];
        $blocks_html = self::to_block_html($blocks);

        $rest_payload = [
            'title'      => $payload['title']      ?? '',
            'status'     => $payload['status']     ?? 'draft',
            'content'    => ($payload['content'] ?? '') . $blocks_html,
            'categories' => $payload['categories'] ?? [],
        ];

        if (! empty($payload['featured_media'])) {
            $rest_payload['featured_media'] = (int) $payload['featured_media'];
        }

        if (! empty($payload['meta'])) {
            $rest_payload['meta'] = self::normalize_meta_keys($payload['meta']);
        }

        return $rest_payload;
    }

    /**
     * Map JSON payload meta field names to ACF field keys.
     * The REST API stores post meta under ACF's field keys, so raw names
     * (e.g. "faq_enable") must be translated (e.g. "field_sp_faq_enable").
     *
     * @param array $meta The meta map from the JSON payload.
     * @return array Meta map with ACF field keys.
     */
    private static function normalize_meta_keys(array $meta): array
    {
        $normalized = [];
        foreach ($meta as $key => $value) {
            $normalized[self::META_KEY_MAP[$key] ?? $key] = $value;
        }
        return $normalized;
    }

    // ─────────────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────────────

    private static function render_block(array $block): string
    {
        $section_heading = $block['section_heading'] ?? '';
        $section_id      = $block['section_id']      ?? '';
        $content_items   = $block['content_items']   ?? [];

        $data = [];

        // Top-level section fields
        $data[self::KEY_SECTION_HEADING] = $section_heading;
        if ($section_heading !== '') {
            $data['_' . self::KEY_SECTION_HEADING] = self::BLOCK_KEY_MAP[self::KEY_SECTION_HEADING];
        }

        $data[self::KEY_SECTION_ID] = $section_id;
        if ($section_id !== '') {
            $data['_' . self::KEY_SECTION_ID] = self::BLOCK_KEY_MAP[self::KEY_SECTION_ID];
        }

        // Flatten content_items into underscore-indexed keys
        foreach ($content_items as $idx => $item) {
            $prefix = self::prefix(self::KEY_CONTENT_ITEMS, $idx);

            $item_type = $item['item_type'] ?? 'text';
            $data[$prefix . '_' . self::KEY_ITEM_TYPE] = $item_type;
            $data['_' . $prefix . '_' . self::KEY_ITEM_TYPE] = self::BLOCK_KEY_MAP[self::KEY_ITEM_TYPE];

            if ($item_type === 'text') {
                $data = self::add_text_fields($data, $prefix, $item);
            } elseif ($item_type === 'image') {
                $data = self::add_image_fields($data, $prefix, $item);
            } elseif ($item_type === 'table') {
                $data = self::add_table_fields($data, $prefix, $item);
            }
        }

        // content_items count
        $data[self::KEY_CONTENT_ITEMS] = count($content_items);
        $data['_' . self::KEY_CONTENT_ITEMS] = self::BLOCK_KEY_MAP[self::KEY_CONTENT_ITEMS];

        $encoded = wp_json_encode($data);

        return '<!-- wp:acf/article-section {"name":"acf/article-section","data":' . $encoded . ',"mode":"preview"} -->' . "\n"
            . '<!-- /wp:acf/article-section -->' . "\n";
    }

    private static function add_text_fields(array $data, string $prefix, array $item): array
    {
        $text_heading = $item['text_heading'] ?? '';
        $text_id      = $item['text_id']      ?? '';
        $text_content = $item['text_content'] ?? '';

        $data[$prefix . '_' . self::KEY_TEXT_HEADING] = $text_heading;
        if ($text_heading !== '') {
            $data['_' . $prefix . '_' . self::KEY_TEXT_HEADING] = self::BLOCK_KEY_MAP[self::KEY_TEXT_HEADING];
        }

        $data[$prefix . '_' . self::KEY_TEXT_ID] = $text_id;
        if ($text_id !== '') {
            $data['_' . $prefix . '_' . self::KEY_TEXT_ID] = self::BLOCK_KEY_MAP[self::KEY_TEXT_ID];
        }

        $data[$prefix . '_' . self::KEY_TEXT_CONTENT] = $text_content;
        if ($text_content !== '') {
            $data['_' . $prefix . '_' . self::KEY_TEXT_CONTENT] = self::BLOCK_KEY_MAP[self::KEY_TEXT_CONTENT];
        }

        return $data;
    }

    private static function add_image_fields(array $data, string $prefix, array $item): array
    {
        $image     = $item['image']         ?? '';
        $image_alt = $item['image_alt']      ?? '';
        $caption   = $item['image_caption']  ?? '';

        $data[$prefix . '_' . self::KEY_IMAGE] = $image;
        if ($image !== '') {
            $data['_' . $prefix . '_' . self::KEY_IMAGE] = self::BLOCK_KEY_MAP[self::KEY_IMAGE];
        }

        $data[$prefix . '_' . self::KEY_IMAGE_ALT] = $image_alt;
        if ($image_alt !== '') {
            $data['_' . $prefix . '_' . self::KEY_IMAGE_ALT] = self::BLOCK_KEY_MAP[self::KEY_IMAGE_ALT];
        }

        $data[$prefix . '_' . self::KEY_IMAGE_CAPTION] = $caption;
        if ($caption !== '') {
            $data['_' . $prefix . '_' . self::KEY_IMAGE_CAPTION] = self::BLOCK_KEY_MAP[self::KEY_IMAGE_CAPTION];
        }

        return $data;
    }

    private static function add_table_fields(array $data, string $prefix, array $item): array
    {
        $table_rows = $item['table_rows'] ?? [];

        foreach ($table_rows as $row_idx => $row) {
            $row_prefix = self::prefix($prefix . '_' . self::KEY_TABLE_ROWS, $row_idx);

            $row_items = $row['row_items'] ?? [];

            foreach ($row_items as $cell_idx => $cell) {
                $cell_prefix = self::prefix($row_prefix . '_' . self::KEY_ROW_ITEMS, $cell_idx);
                $content = $cell['item_content'] ?? '';

                $data[$cell_prefix . '_' . self::KEY_ROW_ITEM_CONTENT] = $content;
                if ($content !== '') {
                    $data['_' . $cell_prefix . '_' . self::KEY_ROW_ITEM_CONTENT] = self::BLOCK_KEY_MAP[self::KEY_ROW_ITEM_CONTENT];
                }
            }

            // row_items count per row
            $row_items_key = $row_prefix . '_' . self::KEY_ROW_ITEMS;
            $data[$row_items_key] = count($row_items);
            $data['_' . $row_items_key] = self::BLOCK_KEY_MAP[self::KEY_ROW_ITEMS];
        }

        // table_rows count
        $table_rows_key = $prefix . '_' . self::KEY_TABLE_ROWS;
        $data[$table_rows_key] = count($table_rows);
        $data['_' . $table_rows_key] = self::BLOCK_KEY_MAP[self::KEY_TABLE_ROWS];

        return $data;
    }

    /**
     * Build a WordPress-style underscore-indexed field name.
     * E.g. content_items + 0 + item_type  →  content_items_0_item_type
     */
    private static function prefix(string $base, $index): string
    {
        return $base . '_' . $index;
    }
}
