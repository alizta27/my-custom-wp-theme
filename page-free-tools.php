<?php

/**
 * Template Name: Free Tools
 */

get_header(); ?>

<main>

   <?php
   // ─── Hero ───────────────────────────────────────────────────
   $hero_badge = get_field('ft_hero_badge');
   $hero_title = get_field('ft_hero_title');
   $hero_sub = get_field('ft_hero_subtitle');
   $hero_image = get_field('ft_hero_image');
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
         $stat1_val = get_field('ft_hero_stat_1_value');
         $stat1_lab = get_field('ft_hero_stat_1_label');
         $stat2_val = get_field('ft_hero_stat_2_value');
         $stat2_lab = get_field('ft_hero_stat_2_label');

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

   <div class="ft-free-tools-wrapper">
      <?php
      // ─── Free Tool UI (Static HTML) ──────────────────────────────
      echo get_field('ft_free_tool_html');
      ?>
   </div>

   <?php
   // ─── Features ───────────────────────────────────────────────
   $cards = [];
   if (have_rows('ft_features_cards')) {
      while (have_rows('ft_features_cards')) {
         the_row();
         $cards[] = [
            'icon' => get_sub_field('ft_features_icon'),
            'title' => get_sub_field('ft_features_card_title'),
            'desc' => get_sub_field('ft_features_card_desc'),
         ];
      }
   }

   get_template_part('component/features-grid/features-grid', null, [
      'heading' => get_field('ft_features_heading'),
      'description' => get_field('ft_features_description'),
      'cards' => $cards,
   ]);
   ?>

   <?php
   // ─── Guides ──────────────────────────────────────────────────
   $guide_sections = [];
   if (have_rows('ft_guide_sections')) {
      while (have_rows('ft_guide_sections')) {
         the_row();
         $section = [
            'heading' => get_sub_field('ft_guide_heading'),
            'image' => get_sub_field('ft_guide_image'),
            'content' => []
         ];

         if (have_rows('ft_guide_content')) {
            while (have_rows('ft_guide_content')) {
               the_row();
               $section['content'][] = [
                  'heading' => get_sub_field('ft_guide_block_heading'),
                  'text' => get_sub_field('ft_guide_block_text')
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


   <!-- 3. Explore More Features Grid (Other Page Component) -->
   <?php
   // ─── Fetch tools pages dynamically ──────────────────────
   $tools_query = new WP_Query([
      'post_type' => 'page',
      'post_status' => 'publish',
      'posts_per_page' => -1,
      'tax_query' => [
         [
            'taxonomy' => 'page_category',
            'field' => 'slug',
            'terms' => 'free-tools',
         ]
      ],
   ]);
   $tools = $tools_query->posts;
   ?>

   <?php
   get_template_part('component/other-page/other-page', null, [
      'heading' => 'Explore More Free Tools',
      'subheading' => 'Check out our collection of free LinkedIn tools designed to boost your growth.',
      'features' => $tools,
      'desc_field' => 'ft_hero_subtitle',
      'see_all_link' => home_url('/free-tools'),
      'see_all_text' => 'See All Free Tools'
   ]);
   ?>

   <!-- Banner 1 -->
   <?php get_template_part('component/massive-cta/massive-cta', null, [
      'btn1_text' => 'Start Your Free Trial',
      'btn1_link' => 'https://dashboard.growreach.app/start',
      'btn2_text' => 'See Plans & Pricing',
      'btn2_link' => home_url('/pricing')
   ]); ?>

   <!-- FAQs -->
   <?php
   $faq_items = [];
   if (have_rows('ft_faq_items')) {
      while (have_rows('ft_faq_items')) {
         the_row();
         $faq_items[] = [
            'question' => get_sub_field('ft_faq_question'),
            'answer' => get_sub_field('ft_faq_answer'),
         ];
      }
   }
   get_template_part('component/faq-section/faq-section', null, [
      'heading' => get_field('ft_faq_heading'),
      'items' => $faq_items,
   ]);
   ?>

   <!-- Banner 2 -->
   <?php get_template_part('component/cta-banner/cta-banner', null, [
      'btn1_text' => 'Start Your Free Trial',
      'btn1_link' => 'https://dashboard.growreach.app/start',
      'btn2_text' => 'See Plans & Pricing',
      'btn2_link' => home_url('/pricing')
   ]); ?>
</main>

<?php get_footer(); ?>

<!-- Email Gate Popup -->
<script>
   window.GR_VERIFY_URL = '<?php echo esc_url(rest_url('gr/v1/verify-email')); ?>';
</script>
<div id="gr-email-popup" class="gr-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="gr-popup-title">
   <div class="gr-popup-card">
      <button id="gr-popup-close" class="gr-popup-close" aria-label="Close popup">
         <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
         </svg>
      </button>



      <h2 id="gr-popup-title" class="gr-popup-title">Please Verify & Get Your Result</h2>
      <p class="gr-popup-subtitle">Complete this quick step to continue and access our free tool</p>

      <form id="gr-email-form" class="gr-popup-form" novalidate>
         <input type="text" name="website" id="gr-email-honey" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">

         <div class="gr-form-field">
            <label for="gr-email-input" class="gr-form-label">Email *</label>
            <input
               type="email"
               id="gr-email-input"
               name="email"
               class="gr-form-input"
               placeholder="Enter your email"
               autocomplete="email"
               required>
            <span id="gr-email-error" class="gr-form-error" role="alert"></span>
         </div>

         <button type="submit" id="gr-email-submit" class="gr-form-submit">
            Submit
         </button>


      </form>
   </div>
</div>

<!-- Success Popup -->
<div id="gr-success-popup" class="gr-popup-overlay" role="dialog" aria-modal="true" aria-labelledby="gr-success-title">
   <div class="gr-popup-card gr-success-card">
      <div class="gr-success-icon">
         <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
         </svg>
      </div>
      <h2 id="gr-success-title" class="gr-success-title">Link Sent To Your Email</h2>
      <p class="gr-success-subtitle">We have sent you an access link to the provided email. Please check your inbox to continue.</p>
      <button id="gr-success-okay" class="gr-success-btn">Okay</button>
   </div>
</div>

<style>
   .gr-popup-overlay {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, 0.55);
      backdrop-filter: blur(4px);
      -webkit-backdrop-filter: blur(4px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 99999;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.25s ease, visibility 0.25s ease;
      padding: 20px;
   }

   .gr-popup-overlay.is-visible {
      opacity: 1;
      visibility: visible;
   }

   .gr-popup-card {
      background: #fff;
      border-radius: 20px;
      padding: 24px 40px 36px;
      max-width: 480px;
      width: 100%;
      position: relative;
      text-align: center;
      box-shadow: 0 24px 64px rgba(0, 0, 0, 0.18), 0 4px 12px rgba(0, 0, 0, 0.06);
      transform: translateY(16px);
      transition: transform 0.25s ease;
   }

   .gr-popup-overlay.is-visible .gr-popup-card {
      transform: translateY(0);
   }

   .gr-popup-close {
      position: absolute;
      top: 16px;
      right: 16px;
      background: #f3f4f6;
      border: none;
      border-radius: 50%;
      width: 36px;
      height: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      color: #6b7280;
      transition: background 0.2s, color 0.2s;
      padding: 0;
   }

   .gr-popup-close:hover {
      background: #e5e7eb;
      color: #111;
   }

   .gr-popup-icon {
      width: 64px;
      height: 64px;
      background: #eff6ff;
      color: #191bc5;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
   }

   .gr-popup-title {
      font-size: 18px;
      font-weight: 800;
      color: #111827;
      letter-spacing: -0.5px;
      margin: 0 0 10px;
      text-align: start;
   }

   .gr-popup-subtitle {
      font-size: 14px;
      color: #6b7280;
      line-height: 1.6;
      margin: 0 0 28px;
      text-align: start;
   }

   .gr-popup-form {
      text-align: left;
   }

   .gr-form-field {
      margin-bottom: 16px;
   }

   .gr-form-label {
      display: block;
      font-size: 0.875rem;
      font-weight: 600;
      color: #374151;
      margin-bottom: 8px;
   }

   .gr-form-input {
      width: 100%;
      padding: 13px 16px;
      border: 1.5px solid #d1d5db;
      border-radius: 10px;
      font-size: 0.95rem;
      color: #111827;
      background: #fff;
      transition: border-color 0.2s, box-shadow 0.2s;
      outline: none;
      box-sizing: border-box;
   }

   .gr-form-input::placeholder {
      color: #9ca3af;
   }

   .gr-form-input:focus {
      border-color: #191bc5;
      box-shadow: 0 0 0 3px rgba(25, 27, 197, 0.1);
   }

   .gr-form-input.input-error {
      border-color: #ef4444;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
   }

   .gr-form-error {
      display: block;
      font-size: 0.8rem;
      color: #ef4444;
      margin-top: 6px;
      min-height: 1.2em;
   }

   .gr-form-submit {
      width: 100%;
      padding: 14px 24px;
      background: linear-gradient(135deg, #191bc5, #3b82f6);
      color: #fff;
      border: none;
      border-radius: 50px;
      font-size: 0.95rem;
      font-weight: 700;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: opacity 0.2s, transform 0.15s;
   }

   .gr-form-submit:hover:not(:disabled) {
      opacity: 0.92;
      transform: translateY(-1px);
   }

   .gr-form-submit:disabled {
      opacity: 0.7;
      cursor: not-allowed;
   }

   .gr-form-disclaimer {
      font-size: 0.78rem;
      color: #9ca3af;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      margin: 0;
   }

   @media (max-width: 480px) {
      .gr-popup-card {
         padding: 22px 24px 28px;
      }

      .gr-popup-title {
         font-size: 18px;
      }
   }

   /* ── Success Popup ── */
   .gr-success-card {
      padding: 32px !important;
   }

   .gr-success-icon {
      width: 64px;
      height: 64px;
      background: #dcfce7;
      border-radius: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
   }

   .gr-success-title {
      font-size: 1.25rem;
      font-weight: 800;
      color: #111827;
      letter-spacing: -0.4px;
      margin: 0 0 12px;
   }

   .gr-success-subtitle {
      font-size: 0.9rem;
      color: #6b7280;
      line-height: 1.6;
      margin: 0 0 28px;
   }

   .gr-success-btn {
      padding: 12px 32px;
      background: #191bc5;
      color: #fff;
      border: none;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 700;
      cursor: pointer;
      transition: opacity 0.2s, transform 0.15s;
      width: 100%;
   }

   .gr-success-btn:hover {
      opacity: 0.9;
      transform: translateY(-1px);
   }
</style>