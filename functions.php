<?php

/**
 * GrowReach Template — Content Pipeline Functions
 * Handles all automatic transformations for Category 7 posts
 */

// REQUIRED FILES
require_once get_template_directory() . '/footer-menus.php';
require_once get_template_directory() . '/header-menus.php';
require_once get_template_directory() . '/func-for-pages.php';
require_once get_template_directory() . '/functions/acf/free-tools.php';
require_once get_template_directory() . '/functions/acf/features.php';
require_once get_template_directory() . '/functions/acf/homepage.php';
require_once get_template_directory() . '/functions/acf/block-article-section.php';
require_once get_template_directory() . '/functions/acf/single-post.php';
require_once get_template_directory() . '/functions/acf/comparison-hub.php';
require_once get_template_directory() . '/functions/acf/article-hub.php';
require_once get_template_directory() . '/functions/rest-article-endpoint.php';
require_once get_template_directory() . '/functions/rest-email-gate.php';
require_once get_template_directory() . '/functions/rest-comparison-pages.php';

// Import asset enqueuing logic
require_once get_template_directory() . '/functions/enqueue-css.php';
require_once get_template_directory() . '/functions/enqueue-js.php';

// Debug: is functions.php loading?
if (is_user_logged_in()) {
  add_action('wp_footer', function () {
    echo '<!-- FUNCTIONS.PHP LOADED: ' . date('Y-m-d H:i:s') . ' -->';
  });
}

// ─────────────────────────────────────────────
// THEME SETUP
// ─────────────────────────────────────────────
function growreach_theme_setup()
{
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
  add_theme_support('custom-logo');

  // Enable excerpt support for pages (specifically used for Tool Cards)
  add_post_type_support('page', 'excerpt');

  register_nav_menus(array(
    'primary' => __('Primary Menu', 'gr-post-theme'),
  ));
}
add_action('after_setup_theme', 'growreach_theme_setup');

function growreach_enqueue_global_assets()
{
  // wp_enqueue_style('gr-global', get_template_directory_uri() . '/assets/css/growreach.css', array(), '1.0');
  wp_enqueue_style('growreach-fonts', 'https://fonts.googleapis.com/css?family=Inter:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i%7CPlus%20Jakarta%20Sans:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap', array(), null);
}
add_action('wp_enqueue_scripts', 'growreach_enqueue_global_assets');


// ─────────────────────────────────────────────
// 1. LOAD ASSETS ONLY ON PAGES
// ─────────────────────────────────────────────
function growreach_assets()
{
  if (!is_singular() && !is_author()) {
    return;
  }

  $template_name = get_page_template_slug(get_the_ID());

  // Enqueue CSS
  growreach_enqueue_css($template_name);

  // Enqueue JS
  growreach_enqueue_js($template_name);
}
add_action('wp_enqueue_scripts', 'growreach_assets');

// ─────────────────────────────────────────────
// 2. Allow SVG in REST API and remove wpautop
// ─────────────────────────────────────────────
add_filter('rest_pre_insert_post', function ($prepared_post, $request) {
  $raw_content = $request->get_param('content');

  // content can come as a string or as ['raw' => '...']
  if (is_array($raw_content)) {
    $raw_content = $raw_content['raw'] ?? '';
  }

  if (!empty($raw_content)) {
    $prepared_post->post_content = $raw_content; // bypass kses entirely
  }

  return $prepared_post;
}, 10, 2);

// Also disable wpautop
remove_filter('the_content', 'wpautop');


// ─────────────────────────────────────────────
// 6. SCHEMA MARKUP — injected in <head>
// ─────────────────────────────────────────────

// 6a. Article schema (with real author Person)
function growreach_article_schema()
{
  if (!is_singular() || !true)
    return;
  global $post;

  $author_id = get_post_field('post_author', $post->ID);
  $author_name = get_the_author_meta('display_name', $author_id);
  $author_url = get_author_posts_url($author_id);

  $schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Article',
    'headline' => get_the_title(),
    'description' => get_post_meta($post->ID, '_yoast_wpseo_metadesc', true),
    'datePublished' => get_the_date('c'),
    'dateModified' => get_the_modified_date('c'),
    'url' => get_permalink(),
    'mainEntityOfPage' => get_permalink(),
    'author' => [
      '@type' => 'Person',
      'name' => $author_name,
      'url' => $author_url,
    ],
    'publisher' => [
      '@type' => 'Organization',
      'name' => 'GrowReach',
      'url' => 'https://growreach.app',
      'logo' => [
        '@type' => 'ImageObject',
        'url' => 'https://growreach.app/wp-content/uploads/growreach-logo.png',
      ],
    ],
    'image' => [
      '@type' => 'ImageObject',
      'url' => 'https://growreach.app/wp-content/uploads/og-default.png',
      'width' => 1200,
      'height' => 630,
    ],
  ];

  echo '<script type="application/ld+json">'
    . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>' . "\n";
}
add_action('wp_head', 'growreach_article_schema');


// 6b. FAQ schema (auto-detected from H3 + P pairs)
function growreach_faq_schema()
{
  if (!is_singular() || !true)
    return;
  global $post;

  preg_match_all(
    '/<h3[^>]*>(.*?)<\/h3>\s*<p>(.*?)<\/p>/is',
    $post->post_content,
    $matches,
    PREG_SET_ORDER
  );
  if (empty($matches))
    return;

  $faq_items = [];
  foreach ($matches as $match) {
    $question = wp_strip_all_tags($match[1]);
    $answer = wp_strip_all_tags($match[2]);
    if (strlen($question) < 10 || strlen($answer) < 10)
      continue;
    $faq_items[] = [
      '@type' => 'Question',
      'name' => $question,
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => $answer,
      ],
    ];
  }

  if (empty($faq_items))
    return;

  $schema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faq_items,
  ];

  echo '<script type="application/ld+json">'
    . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>' . "\n";
}
add_action('wp_head', 'growreach_faq_schema');


// 6c. Organization schema with SameAs (site-wide, on all pages)
function growreach_organization_schema()
{
  if (is_admin())
    return;

  $schema = [
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => 'GrowReach',
    'url' => 'https://growreach.app',
    'logo' => 'https://growreach.app/wp-content/uploads/growreach-logo.png',
    'sameAs' => [
      'https://www.linkedin.com/company/growreach',
      // Add Twitter, ProductHunt, G2, Capterra as they go live
    ],
  ];

  echo '<script type="application/ld+json">'
    . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>' . "\n";
}
add_action('wp_head', 'growreach_organization_schema');


// 6d. ProfilePage schema — on author archive pages only
function growreach_profilepage_schema()
{
  if (!is_author())
    return;

  $author_id = get_queried_object_id();
  $name = get_the_author_meta('display_name', $author_id);
  $bio = get_the_author_meta('description', $author_id);
  $url = get_author_posts_url($author_id);
  $linkedin = get_the_author_meta('user_url', $author_id);

  $schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ProfilePage',
    'url' => $url,
    'mainEntity' => [
      '@type' => 'Person',
      'name' => $name,
      'description' => $bio,
      'url' => $url,
      'worksFor' => [
        '@type' => 'Organization',
        'name' => 'GrowReach',
        'url' => 'https://growreach.app',
      ],
      'sameAs' => array_values(array_filter([$linkedin])),
    ],
  ];

  echo '<script type="application/ld+json">'
    . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>' . "\n";
}
add_action('wp_head', 'growreach_profilepage_schema');


// ─────────────────────────────────────────────
// 7. OPEN GRAPH + TWITTER CARD TAGS
// ─────────────────────────────────────────────
function growreach_og_tags()
{
  if (!is_singular() || !true)
    return;
  global $post;

  $title = get_the_title();
  $desc = get_post_meta($post->ID, '_yoast_wpseo_metadesc', true);
  $og_img = 'https://growreach.app/wp-content/uploads/og-default.png'; // replace with dynamic generator URL

  echo '<meta property="og:type" content="article">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($desc) . '">' . "\n";
  echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '">' . "\n";
  echo '<meta property="og:image" content="' . esc_url($og_img) . '">' . "\n";
  echo '<meta property="og:image:width" content="1200">' . "\n";
  echo '<meta property="og:image:height" content="630">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
  echo '<meta name="twitter:image" content="' . esc_url($og_img) . '">' . "\n";
}
add_action('wp_head', 'growreach_og_tags');


// ─────────────────────────────────────────────
// 8. HELPER — reading time calculation
// ─────────────────────────────────────────────
function growreach_reading_time($post_id = null)
{
  $post_id = $post_id ?: get_the_ID();
  $content = get_post_field('post_content', $post_id);
  $word_count = str_word_count(wp_strip_all_tags($content));
  return max(1, (int) round($word_count / 200));
}


// 9. TEMPLATE LOADER — respect custom page templates
function growreach_load_template($template)
{
  if (is_page()) {
    $page_template = get_post_meta(get_the_ID(), '_wp_page_template', true);
    if ($page_template && $page_template !== 'default') {
      $located = locate_template($page_template);
      if ($located) {
        return $located;
      }
    }
  }

  // Only use single.php for actual posts, not pages
  if (is_singular('post')) {
    $custom = get_template_directory() . '/single.php';
    if (file_exists($custom))
      return $custom;
  }

  return $template;
}
add_filter('template_include', 'growreach_load_template');

// Allow unfiltered HTML for administrators via REST API
add_filter('map_meta_cap', function ($caps, $cap, $user_id, $args) {
  if ($cap === 'unfiltered_html') {
    if (user_can($user_id, 'administrator')) {
      $caps = ['exist'];
    }
  }
  return $caps;
}, 10, 4);

add_filter('content_save_pre', function ($content) {
  // Fix encoding issues
  $content = mb_convert_encoding($content, 'UTF-8', 'UTF-8');
  return $content;
});

// Debug: check what content looks like when the filter runs
add_filter('the_content', function ($content) {
  if (is_user_logged_in() && current_user_can('administrator')) {
    file_put_contents(
      get_template_directory() . '/debug_content.txt',
      "=== RAW CONTENT ===\n" . substr($content, 0, 500) . "\n\n=== LAST 200 ===\n" . substr($content, -200)
    );
  }
  return $content;
}, 1); // run FIRST to capture raw content


// ─────────────────────────────────────────────
// 8. POST CUSTOM FIELDS — add any custom fields or meta boxes here
// ─────────────────────────────────────────────

add_action('init', function () {
  register_post_meta('post', 'hero_badge', [
    'show_in_rest' => true,
    'single' => true,
    'type' => 'string',
    'auth_callback' => function () {
      return current_user_can('edit_posts');
    }
  ]);
  register_post_meta('post', 'hero_short_desc', [
    'show_in_rest' => true,
    'single' => true,
    'type' => 'string',
    'auth_callback' => function () {
      return current_user_can('edit_posts');
    }
  ]);
  register_post_meta('post', 'post_highlights_content', [
    'show_in_rest' => true,
    'single' => true,
    'type' => 'string',
    'auth_callback' => function () {
      return current_user_can('edit_posts');
    }
  ]);
  register_post_meta('post', 'post_highlights_title', [
    'show_in_rest' => true,
    'single' => true,
    'type' => 'string',
    'auth_callback' => function () {
      return current_user_can('edit_posts');
    }
  ]);
});

// ─────────────────────────────────────────────
// 9. AUTHOR PAGE PAGINATION (Max 6 posts)
// ─────────────────────────────────────────────
add_action('pre_get_posts', function ($query) {
  if (!is_admin() && $query->is_main_query() && is_author()) {
    $query->set('posts_per_page', 6);
  }
});

// ─────────────────────────────────────────────
// 10. ADMIN BLOCK EDITOR SIDEBAR RESIZE
// ─────────────────────────────────────────────
add_action('admin_enqueue_scripts', function ($hook) {
  // Only load on block editor (post.php / post-new.php)
  if (!in_array($hook, ['post.php', 'post-new.php']))
    return;
  wp_enqueue_script(
    'gr-sidebar-resize',
    get_template_directory_uri() . '/admin/js/sidebar-resize.js',
    [],
    '1.0',
    true
  );
});

// Sidebar resize handle styles
add_action('admin_head', function () {
  echo '<style>
    .interface-complementary-area__fill,
    .editor-sidebar {
        position: relative !important;
    }
    .sidebar-resize-handle {
        position: absolute;
        top: 0;
        left: 0;
        width: 12px;
        height: 100%;
        cursor: col-resize;
        z-index: 9999;
    }
    .sidebar-resize-handle::before {
        content: "⋮";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 18px;
        color: #3858e9;
        opacity: 0.3;
        letter-spacing: 1px;
        transition: opacity 0.2s, color 0.2s;
    }
    .sidebar-resize-handle:hover::before {
        opacity: 1;
        color: #1d4ed8;
    }
    </style>';
});

add_filter('rest_allow_anonymous_comments', '__return_true');

// More specifically, grant unfiltered_html via REST:
add_filter('map_meta_cap', function ($caps, $cap, $user_id) {
  if ($cap === 'unfiltered_html') {
    return ['exist'];
  }
  return $caps;
}, 10, 3);
