<?php

/**
 * 1. Register Custom Taxonomy for Pages
 */
function add_page_taxonomy()
{
   register_taxonomy('page_category', 'page', [
      'label' => 'Page Categories',
      'hierarchical' => true,
      'show_ui' => true,
      'show_admin_column' => true,
      'rewrite' => ['slug' => 'page-category'],
      'show_in_rest' => true,
   ]);
}
add_action('init', 'add_page_taxonomy');


/**
 * 2. Ensure Terms Exist (auto-create)
 */
function ensure_page_categories_exist()
{
   $categories = [
      'free-tools' => [
         'label' => 'Free Tools',
         'children' => [
            'most-popular' => 'Most Popular'
         ]
      ],
      'use-cases' => ['label' => 'Use Case Pages'],
      'features' => ['label' => 'Feature Pages'],
      'comparisons' => ['label' => 'Comparison Pages'],
      'legal' => ['label' => 'Legal Pages'],
   ];

   foreach ($categories as $slug => $data) {

      // Create parent
      if (!term_exists($slug, 'page_category')) {
         $parent = wp_insert_term($data['label'], 'page_category', [
            'slug' => $slug,
         ]);
         $parent_id = $parent['term_id'];
      } else {
         $parent_term = get_term_by('slug', $slug, 'page_category');
         $parent_id = $parent_term->term_id;
      }

      // Create children if exist
      if (isset($data['children'])) {
         foreach ($data['children'] as $child_slug => $child_label) {
            if (!term_exists($child_slug, 'page_category')) {
               wp_insert_term($child_label, 'page_category', [
                  'slug'   => $child_slug,
                  'parent' => $parent_id,
               ]);
            }
         }
      }
   }
}
add_action('init', 'ensure_page_categories_exist');


/**
 * 3. Add Admin Sidebar Submenus (under Pages)
 */
function add_page_category_menus()
{
   $categories = [
      [
         'slug' => 'use-cases',
         'label' => 'Use Case Pages',
         'icon' => 'dashicons-lightbulb',
         'position' => 21,
      ],
      [
         'slug' => 'features',
         'label' => 'Feature Pages',
         'icon' => 'dashicons-star-filled',
         'position' => 22,
      ],
      [
         'slug' => 'comparisons',
         'label' => 'Comparison Pages',
         'icon' => 'dashicons-randomize',
         'position' => 23,
      ],
      [
         'slug' => 'free-tools',
         'label' => 'Free Tools',
         'icon' => 'dashicons-admin-tools',
         'position' => 24,
      ],
      [
         'slug' => 'legal',
         'label' => 'Legal Pages',
         'icon' => 'dashicons-shield',
         'position' => 25,
      ],
   ];

   foreach ($categories as $cat) {

      add_menu_page(
         $cat['label'], // page title
         $cat['label'], // menu label
         'edit_pages',  // capability
         'edit.php?post_type=page&page_category=' . $cat['slug'],
         '',            // no callback needed
         $cat['icon'],  // icon
         $cat['position']
      );
   }
}
add_action('admin_menu', 'add_page_category_menus');

/**
 * 4. Filter Pages by Custom Taxonomy in Admin
 */
function page_category_filter_query($query)
{
   global $pagenow, $typenow;

   if (
      is_admin() &&
      $query->is_main_query() &&
      $pagenow === 'edit.php' &&
      $typenow === 'page' &&
      isset($_GET['page_category']) &&
      !empty($_GET['page_category'])
   ) {
      $query->set('tax_query', [
         [
            'taxonomy' => 'page_category',
            'field' => 'slug',
            'terms' => sanitize_text_field($_GET['page_category']),
         ]
      ]);
   }
}
add_action('pre_get_posts', 'page_category_filter_query');


/**
 * 5. Highlight Active Menu Correctly
 */
function highlight_page_category_submenu($parent_file)
{
   global $pagenow;

   if ($pagenow === 'edit.php' && isset($_GET['page_category'])) {
      $parent_file = 'edit.php?post_type=page';
   }

   return $parent_file;
}
add_filter('parent_file', 'highlight_page_category_submenu');

/**
 * 6. Page Tags
 */

function add_tags_to_pages()
{
   register_taxonomy_for_object_type('post_tag', 'page');
}
add_action('init', 'add_tags_to_pages');
