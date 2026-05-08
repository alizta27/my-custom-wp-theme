<?php

class Header_Desktop_Walker extends Walker_Nav_Menu
{
   function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
   {
      $classes = empty($item->classes) ? [] : (array) $item->classes;
      $title = strtolower($item->title);

      $has_dropdown = false;
      if ($title === 'features' || $title === 'use cases' || $title === 'free resources' || $title === 'free resource') {
         $has_dropdown = true;
         $classes[] = 'has-dropdown-custom';
      }

      $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
      $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

      $output .= '<div' . $class_names . '>';

      $output .= '<a href="' . $item->url . '" class="header__nav-link">' . $item->title;
      if ($has_dropdown) {
         $output .= ' <i class="fas fa-chevron-down" style="font-size: 0.7em; margin-left: 4px; opacity: 0.7;"></i>';
      }
      $output .= '</a>';

      if ($has_dropdown) {
         $output .= $this->get_dropdown_html($title);
      }

      $output .= '</div>';
   }

   function get_dropdown_html($type)
   {
      $html = '';
      if ($type === 'features' || $type === 'use cases') {
         $slug = ($type === 'features') ? 'features' : 'use-cases';
         $pages = get_posts([
            'post_type' => 'page',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'tax_query' => [
               [
                  'taxonomy' => 'page_category',
                  'field' => 'slug',
                  'terms' => $slug,
               ]
            ]
         ]);

         if (!empty($pages)) {
            $html .= '<div class="dropdown-menu-custom" style="min-width: 350px; padding: 20px;">';
            foreach ($pages as $p) {
               $icon = get_post_meta($p->ID, 'icon', true) ?: 'fa-rocket';
               $excerpt = 'Turn LinkedIn connections into real opportunities.';
               $html .= $this->get_mega_item(get_permalink($p->ID), get_the_title($p->ID), $excerpt, $icon);
            }
            
            // Add "See all" button at the bottom
            $see_all_url = ($type === 'features') ? home_url('/features') : home_url('/use-cases');
            $see_all_text = ($type === 'features') ? 'See all features' : 'See all use cases';
            
            $html .= '<div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.05); text-align: right;">';
            $html .= '<a href="' . esc_url($see_all_url) . '" class="see-all" style="font-size: 0.9rem; font-weight: 600; color: #2563eb; text-decoration: none;">' . $see_all_text . ' &rarr;</a>';
            $html .= '</div>';

            $html .= '</div>';
         }
      } elseif ($type === 'free resources' || $type === 'free resource') {
         $html .= '<div class="mega-menu-custom">';
         $html .= '<div class="mega-menu-container-custom">';

         // Column 1: Resources
         $html .= '<div class="mega-col">';
         $html .= '<h4>Resources</h4>';
         $html .= $this->get_mega_item('/blog', 'Blog', 'Insights and best practices to build and improve your prospecting.', 'fa-file-alt');
         $html .= $this->get_mega_item('/help-center', 'Help Center', 'Clear answers and step-by-step guidance when you need it.', 'fa-question-circle');
         $html .= $this->get_mega_item('/video-tutorials', 'Video Tutorials', 'Launch and scale your outreach in minutes. Master GrowReach fast.', 'fa-video');
         $html .= '</div>';

         // // Column 2: E-books
         // $html .= '<div class="mega-col">';
         // $html .= '<h4>E-books</h4>';
         // $html .= $this->get_mega_item('/prospecting-guide', 'Prospecting Guide', 'Best practices to build and improve your prospecting strategy.', 'fa-book');
         // $html .= $this->get_mega_item('/linkedin-outreach-study', 'LinkedIn Outreach Study', 'What really works in LinkedIn outreach in 2026?', 'fa-chart-line');
         // $html .= $this->get_mega_item('/database-enrichment-guide', 'Database Enrichment Guide', 'Build & enrich your prospect database with effective techniques.', 'fa-database');
         // $html .= '</div>';

         // Column 3: Free Tools
         $html .= '<div class="mega-col">';
         $html .= '<div class="mega-col-header"><h4>Free tools</h4><a href="/free-tools" class="see-all">See all &rarr;</a></div>';

         $tools = get_posts([
            'post_type' => 'page',
            'posts_per_page' => 3,
            'post_status' => 'publish',
            'tax_query' => [
               [
                  'taxonomy' => 'page_category',
                  'field' => 'slug',
                  'terms' => 'free-tools',
               ]
            ]
         ]);

         foreach ($tools as $t) {
            $excerpt = get_the_excerpt($t->ID);
            if (empty($excerpt)) {
               $excerpt = 'Create a powerful result in seconds with our free tool.';
            }
            $html .= $this->get_mega_item(get_permalink($t->ID), get_the_title($t->ID), $excerpt, 'fa-tools');
         }
         $html .= '</div>';

         $html .= '</div>';
         $html .= '</div>';
      }
      return $html;
   }

   function get_mega_item($url, $title, $desc, $icon)
   {
      $icon_html = $icon ? '<div class="mega-item-icon"><i class="fas ' . $icon . '"></i></div>' : '';
      return '<a href="' . $url . '" class="mega-item">' . $icon_html . '<div class="mega-item-content"><strong>' . $title . '</strong><span>' . $desc . '</span></div></a>';
   }
}


class Header_Mobile_Walker extends Walker_Nav_Menu
{
   function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
   {
      $title = strtolower($item->title);
      $has_sub = ($title === 'features' || $title === 'use cases' || $title === 'free resources' || $title === 'free resource');

      if ($has_sub) {
         $output .= '<div class="mobile-nav-item-with-sub">';
         $output .= '<button class="mobile-nav-toggle">' . $item->title . ' <i class="fas fa-chevron-down"></i></button>';
         $output .= '<div class="mobile-nav-sub-menu" style="display:none;">';

         if ($title === 'features' || $title === 'use cases') {
            $slug = ($title === 'features') ? 'features' : 'use-cases';
            $pages = get_posts([
               'post_type' => 'page',
               'posts_per_page' => -1,
               'post_status' => 'publish',
               'tax_query' => [
                  [
                     'taxonomy' => 'page_category',
                     'field' => 'slug',
                     'terms' => $slug,
                  ]
               ]
            ]);
            foreach ($pages as $p) {
               $icon = get_post_meta($p->ID, 'icon', true) ?: 'fa-rocket';
               $excerpt = 'Turn LinkedIn connections into real opportunities.';
               $output .= $this->get_mobile_item(get_permalink($p->ID), get_the_title($p->ID), $excerpt, $icon);
            }
            $see_all_url = ($title === 'features') ? home_url('/features') : home_url('/use-cases');
            $see_all_text = ($title === 'features') ? 'See all features' : 'See all use cases';
            $output .= '<a href="' . esc_url($see_all_url) . '" class="header__mobile-nav-link sub-link see-all-link">' . $see_all_text . ' &rarr;</a>';
         } elseif ($title === 'free resources' || $title === 'free resource') {
            // Mobile Resources
            $output .= '<div class="mobile-sub-section">';
            $output .= '<span class="mobile-sub-label">Resources</span>';
            $output .= $this->get_mobile_item('/blog', 'Blog', 'Insights and best practices to build and improve your prospecting.', 'fa-file-alt');
            $output .= $this->get_mobile_item('/help-center', 'Help Center', 'Clear answers and step-by-step guidance when you need it.', 'fa-question-circle');
            $output .= $this->get_mobile_item('/video-tutorials', 'Video Tutorials', 'Launch and scale your outreach in minutes.', 'fa-video');
            $output .= '</div>';

            // Mobile Free Tools
            $output .= '<div class="mobile-sub-section">';
            $output .= '<span class="mobile-sub-label">Free Tools</span>';
            $tools = get_posts([
               'post_type' => 'page',
               'posts_per_page' => 3,
               'post_status' => 'publish',
               'tax_query' => [
                  [
                     'taxonomy' => 'page_category',
                     'field' => 'slug',
                     'terms' => 'free-tools',
                  ]
               ]
            ]);
            foreach ($tools as $t) {
               $icon = get_post_meta($t->ID, 'icon', true) ?: 'fa-tools';
               // $excerpt = get_the_excerpt($t->ID);
               $excerpt = 'Create a powerful result in seconds with our free tool.';
               $output .= $this->get_mobile_item(get_permalink($t->ID), get_the_title($t->ID), $excerpt, $icon);
            }
            $output .= '<a href="/free-tools" class="header__mobile-nav-link sub-link see-all-link">See all tools &rarr;</a>';
            $output .= '</div>';
         }

         $output .= '</div>';
         $output .= '</div>';
      } else {
         $output .= '<a href="' . $item->url . '" class="header__mobile-nav-link">' . $item->title . '</a>';
      }
   }

   function get_mobile_item($url, $title, $desc, $icon)
   {
      $icon_html = $icon ? '<div class="mobile-item-icon" style="width: 40px; height: 40px; background: rgba(37, 99, 235, 0.1); border-radius: 10px; display: flex !important; align-items: center; justify-content: center; color: #2563eb; margin-right: 16px; flex-shrink: 0;"><i class="fas ' . $icon . '" style="font-size: 1.1rem;"></i></div>' : '';
      $desc_html = $desc ? '<span style="display: block !important; font-size: 0.85rem; color: #64748b; font-weight: 400; line-height: 1.5; white-space: normal; text-align: left !important;">' . $desc . '</span>' : '';

      return '<a href="' . $url . '" class="header__mobile-nav-link sub-link" style="display: flex !important; align-items: flex-start !important; padding: 16px 0 !important; border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important; text-decoration: none !important; width: 100% !important;">' .
         $icon_html .
         '<div style="flex: 1; text-align: left !important;"><strong style="display: block !important; color: #ffffff !important; font-size: 1rem !important; font-weight: 700 !important; margin-bottom: 4px !important; text-align: left !important;">' . $title . '</strong>' . $desc_html . '</div>' .
         '</a>';
   }
}


function growreach_register_header_menu()
{
   register_nav_menus([
      'header-nav' => 'Header - Nav',
   ]);
}
add_action('init', 'growreach_register_header_menu');
