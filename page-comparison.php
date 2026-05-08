<?php

/**
 * Template Name: Comparison
 */
get_header(); ?>

<main>

  <?php
  // ─── Hero ───────────────────────────────────────────────────
  $hero_badge = get_field('comp_hero_badge');
  $hero_title = get_field('comp_hero_title');
  $hero_sub = get_field('comp_hero_subtitle');
  $hero_image = get_field('comp_hero_image');
  ?>
  <header class="hero <?php echo empty($hero_image) ? 'no-image' : ''; ?>">
    <div class="container hero-container">
      <span class="badge hero-badge-item"><?php echo esc_html($hero_badge); ?></span>
      <div class="hero-title-item" style="max-width: 940px">
        <h1><?php echo esc_html($hero_title); ?></h1>
      </div>

      <?php if (!empty($hero_image)): ?>
        <div class="hero-image-wrapper">
          <img src="<?php echo esc_url($hero_image['url']); ?>" alt="<?php echo esc_attr($hero_image['alt']); ?>"
            class="hero-image">
        </div>
      <?php endif; ?>

      <div class="hero-subtitle-item" style="max-width: 940px">
        <p class="subtitle"><?php echo esc_html($hero_sub); ?></p>
      </div>

      <?php
      $stat1_val = get_field('comp_hero_stat_1_value');
      $stat1_lab = get_field('comp_hero_stat_1_label');
      $stat2_val = get_field('comp_hero_stat_2_value');
      $stat2_lab = get_field('comp_hero_stat_2_label');

      // Check if at least one stat has a value (allowing '0')
      if ((isset($stat1_val) && $stat1_val !== '') || (isset($stat2_val) && $stat2_val !== '')): ?>
        <div class="stats hero-stats-item">
          <?php if (isset($stat1_val) && $stat1_val !== ''): ?>
            <div class="stat-item">
              <strong><?php echo esc_html($stat1_val); ?></strong>
              <span><?php echo esc_html($stat1_lab); ?></span>
            </div>
          <?php endif; ?>
          <?php if (isset($stat2_val) && $stat2_val !== ''): ?>
            <div class="stat-item">
              <strong><?php echo esc_html($stat2_val); ?></strong>
              <span><?php echo esc_html($stat2_lab); ?></span>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  </header>

  <!-- SECTION: DETAILED FEATURE TABLE -->
  <section class="comparison-detailed-section" style="padding-bottom: 60px;">
    <div class="container">
      <div class="section-header">
        <h2><?php echo esc_html(get_field('comp_table_heading') ?: 'Powerful Creator Targeting Features'); ?></h2>
        <p>
          <?php echo esc_html(get_field('comp_table_subheading') ?: 'Everything you need to connect with industry leaders'); ?>
        </p>
      </div>

      <div class="comp-detailed-table-wrapper">
        <table class="comp-detailed-table">
          <thead>
            <tr>
              <th>Features</th>
              <th>
                <div class="table-logo-header">
                  <?php if (get_field('comp_table_col1_is_brand') !== false): ?>
                    <img
                      src="https://storage.googleapis.com/msgsndr/5xhiZFWUPv9xmYTSSdXO/media/6932b045e6551c876174b88d.png"
                      alt="GrowReach Logo" class="header-gr-icon" />
                  <?php endif; ?>
                  <?php echo esc_html(get_field('comp_table_col1_header') ?: 'GrowReach AI'); ?>
                </div>
              </th>
              <th><?php echo esc_html(get_field('comp_table_col2_header') ?: 'Expandi'); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php
            if (have_rows('comp_table_rows')):
              while (have_rows('comp_table_rows')):
                the_row();
                $feature_name = get_sub_field('feature_name');

                $cross_svg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
                $check_svg = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';

                $col1_status = get_sub_field('col1_status') ?: 'pos';
                $col1_badge = get_sub_field('col1_text_badge');
                $col1_icon = ($col1_status === 'neg') ? $cross_svg : $check_svg;

                $col2_status = get_sub_field('col2_status') ?: 'neg';
                $col2_badge = get_sub_field('col2_text_badge');
                $col2_icon = ($col2_status === 'pos') ? $check_svg : $cross_svg;
                ?>
                <tr>
                  <td><?php echo esc_html($feature_name); ?></td>
                  <td>
                    <div class="status-pack <?php echo esc_attr($col1_status); ?>">
                      <div class="comp-icon <?php echo esc_attr($col1_status); ?>">
                        <?php echo $col1_icon; ?>
                      </div>
                      <?php if ($col1_badge): ?>
                        <span
                          class="status-text-badge class-<?php echo esc_attr($col1_status); ?>"><?php echo esc_html($col1_badge); ?></span>
                      <?php endif; ?>
                    </div>
                  </td>
                  <td>
                    <div class="status-pack <?php echo esc_attr($col2_status); ?>">
                      <div class="comp-icon <?php echo esc_attr($col2_status); ?>">
                        <?php echo $col2_icon; ?>
                      </div>
                      <?php if ($col2_badge): ?>
                        <span
                          class="status-text-badge class-<?php echo esc_attr($col2_status); ?>"><?php echo esc_html($col2_badge); ?></span>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
                <?php
              endwhile;
            else:
              ?>
              <!-- Fallback row for initial page load before ACF data -->
              <tr>
                <td>Comment Automation</td>
                <td>
                  <div class="status-pack pos">
                    <div class="comp-icon pos"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"></polyline>
                      </svg></div>
                    <span class="status-text-badge class-pos">AI POWERED</span>
                  </div>
                </td>
                <td>
                  <div class="status-pack neg">
                    <div class="comp-icon neg"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                      </svg></div>
                    <span class="status-text-badge class-neg">NOT AVAILABLE</span>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <?php
  // ─── Comparison with Price ─────────────────────────────────────
  $card1_features = [];
  if (have_rows('comp_1_features')) {
    while (have_rows('comp_1_features')) {
      the_row();
      $card1_features[] = [
        'status' => get_sub_field('status'),
        'icon' => get_sub_field('icon'),
        'text' => get_sub_field('text'),
      ];
    }
  }

  $card2_features = [];
  if (have_rows('comp_2_features')) {
    while (have_rows('comp_2_features')) {
      the_row();
      $card2_features[] = [
        'status' => get_sub_field('status'),
        'icon' => get_sub_field('icon'),
        'text' => get_sub_field('text'),
      ];
    }
  }

  get_template_part('component/comparison-with-price/comparison-with-price', null, [
    'heading' => get_field('comp_heading'),
    'subheading' => get_field('comp_subheading'),
    'card1_title' => get_field('comp_1_title'),
    'card1_features' => $card1_features,
    'card1_price' => get_field('comp_1_price'),
    'card1_price_desc' => get_field('comp_1_price_desc'),
    'card2_title' => get_field('comp_2_title'),
    'card2_features' => $card2_features,
    'card2_price' => get_field('comp_2_price'),
    'card2_price_desc' => get_field('comp_2_price_desc'),
    'card2_badge' => get_field('comp_2_badge'),
  ]);
  ?>

  <?php
  // ─── Engagement Advantage ──────────────────────────────────────
  $card1_features = [];
  if (have_rows('comp_engage_1_features')) {
    while (have_rows('comp_engage_1_features')) {
      the_row();
      $card1_features[] = [
        'status' => get_sub_field('status'),
        'icon' => get_sub_field('icon'),
        'text' => get_sub_field('text'),
      ];
    }
  }

  $card2_features = [];
  if (have_rows('comp_engage_2_features')) {
    while (have_rows('comp_engage_2_features')) {
      the_row();
      $card2_features[] = [
        'status' => get_sub_field('status'),
        'icon' => get_sub_field('icon'),
        'text' => get_sub_field('text'),
      ];
    }
  }

  get_template_part('component/comparison-advantage/comparison-advantage', null, [
    'heading' => get_field('comp_engage_heading'),
    'subheading' => get_field('comp_engage_subheading'),
    'card1_title' => get_field('comp_engage_1_title'),
    'card1_features' => $card1_features,
    'card2_title' => get_field('comp_engage_2_title'),
    'card2_features' => $card2_features,
    'banner_text' => get_field('comp_engage_banner_text'),
  ]);
  ?>

  <?php
  // ─── Features ───────────────────────────────────────────────
  $cards = [];
  if (have_rows('comp_features_cards')) {
    while (have_rows('comp_features_cards')) {
      the_row();
      $cards[] = [
        'icon' => get_sub_field('comp_features_icon'),
        'title' => get_sub_field('comp_features_card_title'),
        'desc' => get_sub_field('comp_features_card_desc'),
      ];
    }
  }

  get_template_part('component/features-grid/features-grid', null, [
    'heading' => get_field('comp_features_heading'),
    'description' => get_field('comp_features_description'),
    'cards' => $cards,
  ]);
  ?>

  <?php
  // ─── Guides ──────────────────────────────────────────────────
  $guide_sections = [];
  if (have_rows('comp_guide_sections')) {
    while (have_rows('comp_guide_sections')) {
      the_row();
      $section = [
        'heading' => get_sub_field('comp_guide_heading'),
        'image' => get_sub_field('comp_guide_image'),
        'content' => []
      ];

      if (have_rows('comp_guide_content')) {
        while (have_rows('comp_guide_content')) {
          the_row();
          $section['content'][] = [
            'heading' => get_sub_field('comp_guide_block_heading'),
            'text' => get_sub_field('comp_guide_block_text')
          ];
        }
      }
      $guide_sections[] = $section;
    }
  }

  get_template_part('component/guide-section/guide-section', null, [
    'sections' => $guide_sections
  ]);
  ?>


  <?php
  // ─── Fetch comparison pages dynamically ──────────────────────
  $tools_query = new WP_Query([
    'post_type' => 'page',
    'post_status' => 'publish',
    'posts_per_page' => -1,
    'tax_query' => [
      [
        'taxonomy' => 'page_category',
        'field' => 'slug',
        'terms' => 'comparisons',
      ]
    ],
  ]);
  $tools = $tools_query->posts;
  ?>

  <!-- More Comparison (Standardized Component) -->
  <?php
  get_template_part('component/other-page/other-page', null, [
    'heading' => 'Explore More Comparison?',
    'subheading' => 'Check out our comparison with other LinkedIn automation platform.',
    'features' => $tools,
    'desc_field' => 'comp_hero_subtitle',
    'see_all_link' => home_url('/comparison'),
    'see_all_text' => 'See All Comparisons'
  ]);
  ?>

  <!-- Banner 1 -->
  <?php
  get_template_part('component/massive-cta/massive-cta', null, [
    'eyebrow' => 'READY TO UPGRADE?',
    'heading' => 'Switch to the smarter way to grow on LinkedIn.',
    'desc' => 'Stop jumping between tools and struggling with complexity. Get everything you need to find, track, and engage with creators in one powerful platform.',
    'btn1_text' => 'Start Your Free Trial',
    'btn1_link' => 'https://dashboard.growreach.app/start',
    'btn2_text' => 'See Plans & Pricing',
    'btn2_link' => home_url('/pricing')
  ]);
  ?>

  <!-- FAQs -->
  <?php
  $faq_items = [];
  if (have_rows('comp_faq_items')) {
    while (have_rows('comp_faq_items')) {
      the_row();
      $faq_items[] = [
        'question' => get_sub_field('comp_faq_question'),
        'answer' => get_sub_field('comp_faq_answer'),
      ];
    }
  }
  get_template_part('component/faq-section/faq-section', null, [
    'heading' => get_field('comp_faq_heading'),
    'items' => $faq_items,
  ]);
  ?>

  <!-- Banner 2 -->
  <?php
  get_template_part('component/cta-banner/cta-banner', null, [
    'heading' => 'Ready to outpace your competition?',
    'desc' => 'Join the smart creators who switched to GrowReach and never looked back. Start your journey to better engagement today.',
    'btn1_text' => 'Start Your Free Trial',
    'btn1_link' => 'https://dashboard.growreach.app/start',
    'btn2_text' => 'See Plans & Pricing',
    'btn2_link' => home_url('/pricing')
  ]);
  ?>
</main>

<?php get_footer(); ?>