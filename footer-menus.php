<?php

function growreach_register_menus()
{
   register_nav_menus([
      'footer-features' => 'Footer - Features',
      'footer-use-cases' => 'Footer - Use Cases',
      'footer-resources' => 'Footer - Resources',
      'footer-company' => 'Footer - Company',
      'footer-compare' => 'Footer - Compare',
      'footer-free-tools' => 'Footer - Free Tools',
      'footer-legal' => 'Footer - Legal',
   ]);
}
add_action('init', 'growreach_register_menus');


class Footer_Menu_Walker extends Walker_Nav_Menu
{
   function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
   {
      $output .= '<div class="footer__link-item">';
      $output .= '<a href="' . $item->url . '" class="footer__link-text">' . $item->title . '</a>';
      $output .= '</div>';
   }
}


function footer_menu_column($title, $location)
{
   if (!has_nav_menu($location))
      return;
   ?>
   <div class="footer__column">
      <p class="footer__column-title"><?php echo $title; ?></p>
      <div class="footer__column-list">
         <?php wp_nav_menu([
            'theme_location' => $location,
            'container' => false,
            'menu_class' => '',
            'fallback_cb' => false,
            'walker' => new Footer_Menu_Walker(),
            'items_wrap' => '%3$s',
         ]); ?>
      </div>
   </div>
   <?php
}

function footer_page_loop_column($title, $category_slug)
{
   $args = [
      'post_type' => 'page',
      'posts_per_page' => -1,
      'post_status' => 'publish',
      'orderby' => 'menu_order',
      'order' => 'ASC',
      'tax_query' => [
         [
            'taxonomy' => 'page_category',
            'field' => 'slug',
            'terms' => $category_slug,
         ],
      ],
   ];

   $pages = get_posts($args);

   if (empty($pages)) {
      return;
   }
   ?>
      <div class="footer-col">
         <h4><?php echo esc_html($title); ?></h4>
         <ul class="footer-list">
            <?php foreach ($pages as $p): ?>
                  <li><a href="<?php echo esc_url(get_permalink($p->ID)); ?>"><?php echo esc_html(get_the_title($p->ID)); ?></a></li>
            <?php endforeach; ?>
         </ul>
      </div>
   <?php
}


