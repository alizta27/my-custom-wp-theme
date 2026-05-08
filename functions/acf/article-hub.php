<?php

if (function_exists('acf_add_local_field_group')) {

    acf_add_local_field_group(array(
        'key' => 'group_article_hub',
        'title' => 'Article Hub',
        'fields' => array(
            array(
                'key' => 'field_ah_hero_title',
                'label' => 'Hero Title',
                'name' => 'ah_hero_title',
                'type' => 'text',
                'default_value' => 'Insights & Resources',
            ),
            array(
                'key' => 'field_ah_hero_subtitle',
                'label' => 'Hero Subtitle',
                'name' => 'ah_hero_subtitle',
                'type' => 'textarea',
                'rows' => 2,
            ),
            array(
                'key' => 'field_ah_posts_per_page',
                'label' => 'Posts Per Page',
                'name' => 'ah_posts_per_page',
                'type' => 'number',
                'default_value' => 9,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'post_template',
                    'operator' => '==',
                    'value' => 'template-article-hub.php',
                ),
            ),
        ),
    ));

}
