<?php
/**
 * Template Name: Features
 */
get_header(); ?>

<main>

   <?php
   // ─── Hero ───────────────────────────────────────────────────
   $hero_title = get_field('feat_hero_title') ?: get_the_title();
   $hero_desc = get_field('feat_hero_desc') ?: 'This is a summary of what the feature does, providing immediate value proposition and context to the user arriving on this page.';
   $hero_btn_text = get_field('feat_hero_btn_text') ?: 'Book a Demo';
   $hero_btn_link = get_field('feat_hero_btn_link') ?: '#';

   $hero_media_type = get_field('feat_hero_media_type') ?: 'video';
   $hero_image = get_field('feat_hero_hero_image');
   $hero_video = get_field('feat_hero_hero_video');
   ?>
   <!-- 1. Hero Section -->
   <section class="feature-hero">
      <div class="container feature-hero-container">
         <div class="feature-hero-content">
            <div class="breadcrumb">
               <a href="<?php echo home_url(); ?>">Homepage</a> &gt;
               <a href="<?php echo home_url('/features'); ?>">Features</a> &gt;
               <span class="current"><?php echo esc_html(get_the_title()); ?></span>
            </div>

            <h1><?php echo esc_html($hero_title); ?></h1>
            <p class="feature-hero-desc"><?php echo esc_html($hero_desc); ?></p>

            <ul class="feature-benefits-list">
               <?php if (have_rows('feat_hero_benefits')): ?>
                  <?php while (have_rows('feat_hero_benefits')):
                     the_row(); ?>
                     <li><i class="fas fa-check-circle"></i> <?php echo esc_html(get_sub_field('benefit_text')); ?></li>
                  <?php endwhile; ?>
               <?php else: ?>
                  <li><i class="fas fa-check-circle"></i> Highlight top benefit 1</li>
                  <li><i class="fas fa-check-circle"></i> Highlight top benefit 2</li>
                  <li><i class="fas fa-check-circle"></i> Highlight top benefit 3</li>
               <?php endif; ?>
            </ul>

            <div class="feature-hero-actions">
               <a href="<?php echo esc_url($hero_btn_link); ?>"
                  class="btn btn-blue btn-large"><?php echo esc_html($hero_btn_text); ?></a>
            </div>
         </div>

         <div class="feature-hero-media">
            <?php if ($hero_media_type === 'video' && !empty($hero_video)): ?>
               <div class="video-container">
                  <?php
                  // If it starts with http, it's likely a URL for oEmbed. 
                  // Using the_content filter is a reliable way to trigger auto-embed for URLs.
                  echo apply_filters('the_content', $hero_video);
                  ?>
               </div>
            <?php elseif ($hero_media_type === 'image' && !empty($hero_image)): ?>
               <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>"
                  class="hero-image">
            <?php else: ?>
               <div class="video-placeholder">
                  <i class="fas fa-play-circle video-play-icon"></i>
                  <span>Show Feature in action with an In-app demo</span>
               </div>
            <?php endif; ?>
         </div>
      </div>
   </section>

   <?php
   // ─── Engagement Advantage ──────────────────────────────────────
   $card1_features = [];
   if (have_rows('feat_comp_engage_1_features')) {
      while (have_rows('feat_comp_engage_1_features')) {
         the_row();
         $card1_features[] = [
            'status' => get_sub_field('status'),
            'icon' => get_sub_field('icon'),
            'text' => get_sub_field('text'),
         ];
      }
   }

   $card2_features = [];
   if (have_rows('feat_comp_engage_2_features')) {
      while (have_rows('feat_comp_engage_2_features')) {
         the_row();
         $card2_features[] = [
            'status' => get_sub_field('status'),
            'icon' => get_sub_field('icon'),
            'text' => get_sub_field('text'),
         ];
      }
   }

   if (get_field('feat_show_comparison')) {
      get_template_part('component/comparison-advantage/comparison-advantage', null, [
         'heading' => get_field('feat_comp_engage_heading'),
         'subheading' => get_field('feat_comp_engage_subheading'),
         'card1_title' => get_field('feat_comp_engage_1_title'),
         'card1_features' => $card1_features,
         'card2_title' => get_field('feat_comp_engage_2_title'),
         'card2_features' => $card2_features,
         'banner_text' => get_field('feat_comp_engage_banner_text'),
      ]);
   }
   ?>
   <?php
   // ─── Results Stats ──────────────────────────────────────────
   $stats = [];
   if (have_rows('feat_results_stats_items')) {
      while (have_rows('feat_results_stats_items')) {
         the_row();
         $stats[] = [
            'title' => get_sub_field('title'),
            'desc' => get_sub_field('desc'),
            'icon' => get_sub_field('icon'),
         ];
      }
   }

   if (get_field('feat_show_results_stats')) {
      get_template_part('component/results-stats/results-stats', null, [
         'heading' => get_field('feat_results_stats_heading'),
         'subheading' => get_field('feat_results_stats_subheading'),
         'stats' => $stats,
      ]);
   }
   ?>

   <?php
   // ─── Keyword Examples ───────────────────────────────────────
   $examples = [];
   if (have_rows('feat_keyword_examples_items')) {
      while (have_rows('feat_keyword_examples_items')) {
         the_row();
         $examples[] = [
            'title' => get_sub_field('title'),
            'keywords' => get_sub_field('keywords'),
            'roles' => get_sub_field('roles'),
            'result' => get_sub_field('result'),
            'theme' => get_sub_field('theme'),
         ];
      }
   }

   if (get_field('feat_show_keyword_examples')) {
      get_template_part('component/keyword-examples/keyword-examples', null, [
         'heading' => get_field('feat_keyword_examples_heading'),
         'subheading' => get_field('feat_keyword_examples_subheading'),
         'examples' => $examples,
      ]);
   }
   ?>

   <?php
   // ─── Role Grid ──────────────────────────────────────────────
   $roles = [];
   if (have_rows('feat_roles_items')) {
      while (have_rows('feat_roles_items')) {
         the_row();
         $roles[] = [
            'content' => get_sub_field('content'),
         ];
      }
   }

   if (get_field('feat_show_roles')) {
      get_template_part('component/role-grid/role-grid', null, [
         'heading' => get_field('feat_roles_heading'),
         'subheading' => get_field('feat_roles_subheading'),
         'roles' => $roles,
         'footer_text' => get_field('feat_roles_footer_text'),
      ]);
   }
   ?>

   <?php
   // ─── Creator Targeting ──────────────────────────────────────
   $target_items = [];
   if (have_rows('feat_target_items')) {
      while (have_rows('feat_target_items')) {
         the_row();
         $target_items[] = [
            'title' => get_sub_field('title'),
            'value_list' => get_sub_field('value_list'),
            'theme' => get_sub_field('theme'),
         ];
      }
   }

   if (get_field('feat_show_target')) {
      get_template_part('component/creator-targeting/creator-targeting', null, [
         'heading' => get_field('feat_target_heading'),
         'subheading' => get_field('feat_target_subheading'),
         'items' => $target_items,
      ]);
   }
   ?>


   <!-- 2. Capabilities Sections -->
   <div class="capabilities-wrapper">
      <?php if (have_rows('feat_capabilities_list')): ?>
         <?php while (have_rows('feat_capabilities_list')):
            the_row();
            $cap_heading = get_sub_field('feat_cap_heading');
            $cap_desc = get_sub_field('feat_cap_desc');
            $cap_image = get_sub_field('feat_cap_image');
            $cap_layout = get_sub_field('feat_cap_layout') ?: 'layout-text-left';
            ?>
            <section class="capability-section">
               <div class="container capability-container <?php echo esc_attr($cap_layout); ?>">
                  <?php if ($cap_layout === 'layout-text-right'): ?>
                     <div class="capability-media">
                        <?php if (!empty($cap_image)): ?>
                           <img src="<?php echo esc_url($cap_image['url']); ?>" alt="<?php echo esc_attr($cap_image['alt']); ?>"
                              class="content-image">
                        <?php else: ?>
                           <div class="image-placeholder"><i class="far fa-image"></i></div>
                        <?php endif; ?>
                     </div>
                     <div class="capability-content">
                        <h2><?php echo esc_html($cap_heading); ?></h2>
                        <p><?php echo esc_html($cap_desc); ?></p>
                     </div>
                  <?php else: ?>
                     <div class="capability-content">
                        <h2><?php echo esc_html($cap_heading); ?></h2>
                        <p><?php echo esc_html($cap_desc); ?></p>
                     </div>
                     <div class="capability-media">
                        <?php if (!empty($cap_image)): ?>
                           <img src="<?php echo esc_url($cap_image['url']); ?>" alt="<?php echo esc_attr($cap_image['alt']); ?>"
                              class="content-image">
                        <?php else: ?>
                           <div class="image-placeholder"><i class="far fa-image"></i></div>
                        <?php endif; ?>
                     </div>
                  <?php endif; ?>
               </div>
            </section>
         <?php endwhile; ?>
      <?php else: ?>
         <div></div>
      <?php endif; ?>
   </div>

   <?php
   $features_query = new WP_Query([
      'post_type' => 'page',
      'post_status' => 'publish',
      'posts_per_page' => 9,
      'post__not_in' => [get_the_ID()],
      'tax_query' => [
         [
            'taxonomy' => 'page_category',
            'field' => 'slug',
            'terms' => 'features', // assumes the taxonomy term is 'features'
         ]
      ],
   ]);
   $features = $features_query->posts;
   ?>

   <!-- 3. Explore More Features Grid (Other Page Component) -->
   <?php
   get_template_part('component/other-page/other-page', null, [
      'heading' => 'Explore More Powerful Features',
      'subheading' => 'Discover more features designed to streamline your workflow.',
      'features' => $features,
      'desc_field' => 'feat_hero_desc',
      'see_all_link' => home_url('/features'),
      'see_all_text' => 'See All Features'
   ]);
   ?>

   <?php
   get_template_part('component/massive-cta/massive-cta', null, [
      'eyebrow' => 'MASTER YOUR LINKEDIN GROWTH',
      'heading' => 'Everything you need to automate your inbound leads.',
      'desc' => 'GrowReach brings together the best of creator intelligence and safe automation to help you show up where it matters most, every single day.',
      'btn1_text' => 'Start Your Free Trial',
      'btn1_link' => 'https://dashboard.growreach.app/start',
      'btn2_text' => 'See Plans & Pricing',
      'btn2_link' => home_url('/pricing')
   ]);
   ?>

   <?php
   // ─── FAQ ─────────────────────────────────────────────────────
   $faq_items = [];
   if (have_rows('feat_faq_items')) {
      while (have_rows('feat_faq_items')) {
         the_row();
         $faq_items[] = [
            'question' => get_sub_field('feat_faq_question'),
            'answer' => get_sub_field('feat_faq_answer'),
         ];
      }
   }
   get_template_part('component/faq-section/faq-section', null, [
      'heading' => get_field('feat_faq_heading') ?: 'Frequently Asked Questions',
      'items' => $faq_items,
   ]);
   ?>

   <!-- CTA Banner V2 -->
   <?php
   get_template_part('component/cta-banner/cta-banner', null, [
      'heading' => 'Ready to turn features into results?',
      'desc' => 'Put these powerful tools to work for your brand. Start your 14-day free trial today and see the GrowReach difference for yourself.',
      'btn1_text' => 'Get Started for Free',
      'btn1_link' => 'https://dashboard.growreach.app/start',
      'btn2_text' => 'See Plans & Pricing',
      'btn2_link' => home_url('/pricing')
   ]);
   ?>
</main>

<?php get_footer(); ?>