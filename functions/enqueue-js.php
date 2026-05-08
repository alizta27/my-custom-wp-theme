<?php
/**
 * Handle JS Enqueuing
 */
function growreach_enqueue_js($template_name) {
  if (is_page() && ($template_name === 'page-free-tools.php' || $template_name === 'template-free-tools-directory.php' || $template_name === 'page-legal.php' || $template_name === 'page-comparison.php')) {
    wp_enqueue_script(
      'free-tools-js',
      get_template_directory_uri() . '/assets/js/script_free_tools.js',
      [],
      '1.0',
      true
    );

    wp_enqueue_script(
      'tools-js',
      get_template_directory_uri() . '/assets/js/tools.js',
      [],
      '1.0',
      true
    );
  } else if (is_page() && $template_name === 'template-homepage.php') {
    wp_enqueue_script(
      'gr-homepage-js',
      get_template_directory_uri() . '/assets/js/homepage.js',
      [],
      '1.0',
      true
    );
    wp_enqueue_script(
      'free-tools-js',
      get_template_directory_uri() . '/assets/js/script_free_tools.js',
      [],
      '1.0',
      true
    );
  } else {
    wp_enqueue_script(
      'gr-main-js',
      get_template_directory_uri() . '/assets/js/main.js',
      [],
      '1.0',
      true
    );
    wp_enqueue_script(
      'gr-theme-js',
      get_template_directory_uri() . '/assets/js/script.js',
      [],
      '1.0',
      true
    );
  }
}
