<?php
/**
 * Handle CSS Enqueuing
 */
function growreach_enqueue_css($template_name)
{
  // 1. Global Styles
  wp_enqueue_style(
    'gr-custom-ft-header',
    get_template_directory_uri() . '/assets/css/black_header.css',
    [],
    '1.0'
  );
  wp_enqueue_style(
    'gr-black-footer',
    get_template_directory_uri() . '/assets/css/black_footer.css',
    [],
    '1.0'
  );

  wp_enqueue_style(
    'font-awesome-5',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css',
    [],
    '5.15.4'
  );

  // POST / ARTICLE STYLE
  if (is_single()) {
    wp_enqueue_style(
      'gr-article-style',
      get_template_directory_uri() . '/assets/css/article_style.css',
      [],
      '1.0'
    );
  }

  // 2. Page Specific Styles
  if (is_page()) {
    // FREE TOOLS STYLE
    if ($template_name === 'page-free-tools.php') {
      wp_enqueue_style(
        'gr-custom-ft',
        get_template_directory_uri() . '/assets/css/style_free_tools.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-custom-ft-page',
        get_template_directory_uri() . '/assets/css/free_tool_page_style.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-massive-cta',
        get_template_directory_uri() . '/component/massive-cta/massive-cta.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-features-grid',
        get_template_directory_uri() . '/component/features-grid/features-grid.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-guide-section',
        get_template_directory_uri() . '/component/guide-section/guide-section.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-other-page',
        get_template_directory_uri() . '/component/other-page/other-page.css',
        [],
        time()
      );
    }

    // COMPARISON STYLE
    if ($template_name === 'page-comparison.php') {
      wp_enqueue_style(
        'gr-custom-comparison',
        get_template_directory_uri() . '/assets/css/comparison-page.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-comp-with-price',
        get_template_directory_uri() . '/component/comparison-with-price/comparison-with-price.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-comp-advantage',
        get_template_directory_uri() . '/component/comparison-advantage/comparison-advantage.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-features-grid',
        get_template_directory_uri() . '/component/features-grid/features-grid.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-guide-section',
        get_template_directory_uri() . '/component/guide-section/guide-section.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-massive-cta',
        get_template_directory_uri() . '/component/massive-cta/massive-cta.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-other-page',
        get_template_directory_uri() . '/component/other-page/other-page.css',
        [],
        time()
      );
    }

    // FEATURES STYLE
    if ($template_name === 'page-features.php') {
      wp_enqueue_style(
        'gr-custom-features',
        get_template_directory_uri() . '/assets/css/feature_page_style.css',
        [],
        '1.0'
      );
      wp_enqueue_style(
        'gr-comp-advantage',
        get_template_directory_uri() . '/component/comparison-advantage/comparison-advantage.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-results-stats',
        get_template_directory_uri() . '/component/results-stats/results-stats.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-keyword-examples',
        get_template_directory_uri() . '/component/keyword-examples/keyword-examples.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-role-grid',
        get_template_directory_uri() . '/component/role-grid/role-grid.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-creator-targeting',
        get_template_directory_uri() . '/component/creator-targeting/creator-targeting.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-other-page',
        get_template_directory_uri() . '/component/other-page/other-page.css',
        [],
        time()
      );
      wp_enqueue_style(
        'gr-massive-cta',
        get_template_directory_uri() . '/component/massive-cta/massive-cta.css',
        [],
        time()
      );
    }

    // COMPARISON HUB STYLE
    if ($template_name === 'template-comparison-hub.php') {
      wp_enqueue_style(
        'gr-comparison-hub',
        get_template_directory_uri() . '/assets/css/style_comparison_hub.css',
        [],
        '1.0'
      );
    }

    // ARTICLE HUB STYLE
    if ($template_name === 'template-article-hub.php') {
      wp_enqueue_style(
        'gr-article-hub',
        get_template_directory_uri() . '/assets/css/style_article_hub.css',
        [],
        '1.0'
      );
    }

    // FREE TOOLS DIRECTORY STYLE
    if ($template_name === 'template-free-tools-directory.php') {
      wp_enqueue_style(
        'gr-massive-cta',
        get_template_directory_uri() . '/component/massive-cta/massive-cta.css',
        [],
        time()
      );

    }

    // SHARING STYLE
    if ($template_name === 'page-free-tools.php' || $template_name === 'template-free-tools-directory.php' || $template_name === 'page-legal.php' || $template_name === 'page-comparison.php' || $template_name === 'page-features.php') {
      wp_enqueue_style(
        'gr-general',
        get_template_directory_uri() . '/assets/css/general.css',
        [],
        time()
      );
    }

    // HOMEPAGE STYLE
    if ($template_name === 'template-homepage.php') {
      wp_enqueue_style(
        'gr-homepage-style',
        get_template_directory_uri() . '/assets/css/homepage_style.css',
        [],
        '1.0'
      );
    }

    // USE CASES STYLE
    if ($template_name === 'page-use-cases.php') {
      wp_enqueue_style(
        'gr-custom-use-cases',
        get_template_directory_uri() . '/assets/css/use_case_page_style.css',
        [],
        '1.0'
      );
    }
  }
}
