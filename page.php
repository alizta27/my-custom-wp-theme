<?php

$terms = get_the_terms(get_the_ID(), 'page_category');

if ($terms && !is_wp_error($terms)) {
   $slug = $terms[0]->slug; // e.g. "landing", "about", "contact"
   $template = locate_template("page-category-{$slug}.php");
   if ($template) {
      include $template;
      exit;
   }
}

// fallback
get_template_part('template-parts/default-page');
