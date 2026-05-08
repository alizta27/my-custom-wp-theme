<?php
/* Template Name: Homepage Layout */
get_header();
?>
<!-- Mobile Menu -->
<div class="mobile-menu" id="mobileMenu">
   <a href="#features" class="nav-item" onclick="closeMobileMenu()">features</a>
   <a href="#pricing" class="nav-item" onclick="closeMobileMenu()">pricing</a>
   <a href="#how-it-works" class="nav-item" onclick="closeMobileMenu()">how it works</a>
   <a href="#resources" class="nav-item" onclick="closeMobileMenu()">resources</a>
   <a href="#contact" class="nav-item" onclick="closeMobileMenu()">contact us</a>
   <button class="btn btn-outline" style="width: 100%;" onclick="handleSignIn()">Sign In</button>
   <button class="btn btn-primary" style="width: 100%;" onclick="handleStartTrial()">Start 14-Day Free Trial</button>
</div>

<!-- Hero Section -->
<section class="hero">
   <div class="hero-container fade-in-up">
      <div class="hero-content">
         <!-- Badge -->
         <div class="badge">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/star_shine_icon.svg"
               class="badge-icon" alt="Cross">
            <span
               class="badge-text badge-text-red"><?php echo esc_html(get_field('hp_hero_badge_red') ?: 'Cold Outreach Is Dead,'); ?></span>
            <span
               class="badge-text badge-text-green"><?php echo esc_html(get_field('hp_hero_badge_green') ?: ' Make Leads Come To You!'); ?></span>
         </div>

         <!-- Hero Title & Subtitle -->
         <div class="hero-title-container">
            <h1 class="hero-title">
               <?php echo esc_html(get_field('hp_hero_title') ?: 'Turn LinkedIn Comments Into'); ?> <br /> <span
                  class="hero-title-highlight"><?php echo esc_html(get_field('hp_hero_title_highlight') ?: 'Inbound Leads & Connections'); ?></span>
            </h1>

            <!-- Dashboard Image (Mobile Only) -->
            <div class="hero-image-container mobile-only" style="margin-top: 24px; margin-bottom: 24px;">
               <img
                  src="<?php echo esc_url(get_field('hp_hero_dashboard') ?: get_template_directory_uri() . '/assets/images/homepage/dashboard_card.webp'); ?>"
                  alt="Dashboard" class="hero-dashboard-image">
            </div>

            <!-- Stats (Mobile Only) -->
            <div class="stats-container mobile-only" style="margin-top: 0; margin-bottom: 24px; gap: 16px;">
               <div class="stat-item">
                  <div class="stat-value">1000+</div>
                  <div class="stat-label">LinkedIn Daily users</div>
               </div>
               <div class="stat-divider"></div>
               <div class="stat-item">
                  <div class="stat-value">850K+</div>
                  <div class="stat-label">AI comments generated</div>
               </div>
               <div class="stat-divider"></div>
               <div class="stat-item">
                  <div class="stat-value">★ 4.8/5</div>
                  <div class="stat-label">average user rating</div>
               </div>
            </div>

            <p class="hero-subtitle desktop-only">
               <?php echo esc_html(get_field('hp_hero_subtitle') ?: 'Engage with your ideal prospects on LinkedIn automatically while you sleep. Generate qualified leads 24/7 through strategic, AI-powered comments on posts from your target creators and keywords - without lifting a finger.'); ?>
            </p>

            <!-- Subtitle (Mobile Only) -->
            <p class="hero-subtitle mobile-only" style="text-align: center; margin-bottom: 32px;">
               <?php echo esc_html(get_field('hp_hero_subtitle') ?: 'Engage with your ideal prospects on LinkedIn automatically while you sleep. Generate qualified leads 24/7 through strategic, AI-powered comments on posts from your target creators and keywords - without lifting a finger.'); ?>
            </p>
         </div>
      </div>

      <!-- Hero Actions (Desktop Only) -->
      <div class="hero-actions desktop-only">
         <div class="button-group">
            <button class="btn btn-primary btn-large" onclick="handleStartTrial()">Start 14-Day Free Trial</button>
            <button class="btn btn-outline btn-large" onclick="handleWatchDemo()">Watch Demo</button>
         </div>


         <div class="feature-list">
            <?php if (have_rows('hp_hero_features')): ?>
               <?php while (have_rows('hp_hero_features')):
                  the_row(); ?>
                  <div class="feature-item">
                     <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                        class="checkbox-icon" alt="Check">
                     <span class="feature-text"><?php echo esc_html(get_sub_field('text')); ?></span>
                  </div>
               <?php endwhile; ?>
            <?php else: ?>
               <div class="feature-item">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                     class="checkbox-icon" alt="Check">
                  <span class="feature-text">No credit card required - 14-Day trial</span>
               </div>
               <div class="feature-item">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                     class="checkbox-icon" alt="Check">
                  <span class="feature-text">Setup support included</span>
               </div>
            <?php endif; ?>
         </div>
      </div>
   </div>

   <!-- Hero Actions (Mobile Only - Rearranged: Features then Buttons) -->
   <div class="hero-actions mobile-only" style="flex-direction: column-reverse; gap: 24px;">
      <div class="button-group">
         <button class="btn btn-primary btn-large" onclick="handleStartTrial()">Start 14-Day Free Trial</button>
         <button class="btn btn-outline btn-large" onclick="handleWatchDemo()">Watch Demo</button>
      </div>


      <div class="feature-list">
         <?php if (have_rows('hp_hero_features')): ?>
            <?php while (have_rows('hp_hero_features')):
               the_row(); ?>
               <div class="feature-item">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                     class="checkbox-icon" alt="Check">
                  <span class="feature-text"><?php echo esc_html(get_sub_field('text')); ?></span>
               </div>
            <?php endwhile; ?>
         <?php else: ?>
            <div class="feature-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="checkbox-icon" alt="Check">
               <span class="feature-text">No credit card required - 14-Day trial</span>
            </div>
            <div class="feature-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="checkbox-icon" alt="Check">
               <span class="feature-text">Setup support included</span>
            </div>
         <?php endif; ?>
      </div>
   </div>
   </div>

   <!-- Stats (Desktop Only) -->
   <div class="stats-container desktop-only">
      <div class="stat-item">
         <div class="stat-value">1000+</div>
         <div class="stat-label">LinkedIn Daily users</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
         <div class="stat-value">850K+</div>
         <div class="stat-label">AI comments generated</div>
      </div>
      <div class="stat-divider"></div>
      <div class="stat-item">
         <div class="stat-value">★ 4.8/5</div>
         <div class="stat-label">average user rating</div>
      </div>
   </div>

   <!-- Dashboard Image (Desktop Only) -->
   <div class="hero-image-container desktop-only">
      <img
         src="<?php echo esc_url(get_field('hp_hero_dashboard') ?: get_template_directory_uri() . '/assets/images/homepage/dashboard_card.webp'); ?>"
         alt="Dashboard" class="hero-dashboard-image">
   </div>
   </div>
</section>

<!-- Funnel Section -->
<section class="section" id="how-it-works-funnel">
   <div class="section-badge">
      <?php echo esc_html(get_field('hp_funnel_badge') ?: 'From Comments To Inbound Pipeline'); ?>
   </div>
   <h2 class="section-title section-title--long">
      <?php echo esc_html(get_field('hp_funnel_title') ?: 'How strategic commenting turns into warm inbound leads'); ?>
   </h2>
   <p class="section-subtitle">
      <?php echo esc_html(get_field('hp_funnel_subtitle') ?: 'GrowReach turns every comment into part of a repeatable funnel - from targeted posts, to impressions and profile views, to new connections who already know what you do.'); ?>
   </p>

   <div class="funnel-grid">
      <div class="funnel-card">
         <div class="funnel-stage">STAGE 1</div>
         <div class="funnel-desc">Qualified comments on ICP posts</div>
         <div class="funnel-value">127</div>
         <div class="funnel-metric">
            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
               <path
                  d="M9 4L8.375 2.625L7 2L8.375 1.375L9 0L9.625 1.375L11 2L9.625 2.625L9 4ZM9 11L8.375 9.625L7 9L8.375 8.375L9 7L9.625 8.375L11 9L9.625 9.625L9 11ZM4 9.5L2.75 6.75L0 5.5L2.75 4.25L4 1.5L5.25 4.25L8 5.5L5.25 6.75L4 9.5ZM4 7.075L4.5 6L5.575 5.5L4.5 5L4 3.925L3.5 5L2.425 5.5L3.5 6L4 7.075Z"
                  fill="#5992FF" />
            </svg>
            AI generated, approved by you
         </div>
      </div>
      <div class="funnel-card">
         <div class="funnel-stage">STAGE 2</div>
         <div class="funnel-desc">Impressions from those comments</div>
         <div class="funnel-value">19,300</div>
         <div class="funnel-metric">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
               <path d="M7.5 3.125V11.875" stroke="#5992FF" stroke-width="1.25" stroke-linecap="round"
                  stroke-linejoin="round" />
               <path d="M3.125 7.5H11.875" stroke="#5992FF" stroke-width="1.25" stroke-linecap="round"
                  stroke-linejoin="round" />
            </svg>
            3.4X reach
         </div>
      </div>
      <div class="funnel-card">
         <div class="funnel-stage">STAGE 3</div>
         <div class="funnel-desc">Warm profile views from comments</div>
         <div class="funnel-value">482</div>
         <div class="funnel-metric">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="none">
               <path
                  d="M7.5 13.75C10.9518 13.75 13.75 10.9518 13.75 7.5C13.75 4.04822 10.9518 1.25 7.5 1.25C4.04822 1.25 1.25 4.04822 1.25 7.5C1.25 10.9518 4.04822 13.75 7.5 13.75Z"
                  stroke="#5992FF" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
               <path
                  d="M7.5 11.25C9.57107 11.25 11.25 9.57107 11.25 7.5C11.25 5.42893 9.57107 3.75 7.5 3.75C5.42893 3.75 3.75 5.42893 3.75 7.5C3.75 9.57107 5.42893 11.25 7.5 11.25Z"
                  stroke="#5992FF" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
               <path
                  d="M7.5 8.75C8.19036 8.75 8.75 8.19036 8.75 7.5C8.75 6.80964 8.19036 6.25 7.5 6.25C6.80964 6.25 6.25 6.80964 6.25 7.5C6.25 8.19036 6.80964 8.75 7.5 8.75Z"
                  stroke="#5992FF" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Direct attribution tracking
         </div>
      </div>
      <div class="funnel-card funnel-card-active">
         <div class="funnel-stage">STAGE 4</div>
         <div class="funnel-desc">New connections from comments</div>
         <div class="funnel-value">61</div>
         <div class="funnel-metric">
            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
               <path
                  d="M3.8 10.5L2.85 8.9L1.05 8.5L1.225 6.65L0 5.25L1.225 3.85L1.05 2L2.85 1.6L3.8 0L5.5 0.725L7.2 0L8.15 1.6L9.95 2L9.775 3.85L11 5.25L9.775 6.65L9.95 8.5L8.15 8.9L7.2 10.5L5.5 9.775L3.8 10.5ZM4.975 7.025L7.8 4.2L7.1 3.475L4.975 5.6L3.9 4.55L3.2 5.25L4.975 7.025Z"
                  fill="#F2ECFF" />
            </svg>
            High-intent leads
         </div>
      </div>
   </div>

   <div class="funnel-footer">
      <div class="funnel-footer-line"></div>
      <div class="funnel-footer-text">
         <?php echo esc_html(get_field('hp_funnel_footer') ?: 'Example week from a GrowReach Committed plan user, results depend on your audience size, offer, and consistency.'); ?>
      </div>
      <div class="funnel-footer-line"></div>
   </div>
</section>

<!-- Problem & Solution Section -->
<section class="section" id="problem-solution">
   <div class="section-badge"><?php echo esc_html(get_field('hp_comp_badge') ?: 'problem & solution'); ?></div>
   <h2 class="section-title">
      <?php echo esc_html(get_field('hp_comp_title') ?: 'LinkedIn rewards consistent commenting. Your workflow does not.'); ?>
   </h2>
   <p class="section-subtitle">
      <?php echo esc_html(get_field('hp_comp_subtitle') ?: 'You want to build your brand on LinkedIn, but finding the right posts, writing comments from scratch, and tracking what to revisit takes more time and energy than you can give every day.'); ?>
   </p>

   <div class="comparison-container">
      <div class="comparison-card">
         <div class="comparison-title">Manual Process...</div>
         <div class="comparison-list">
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/red_cross_icon.svg"
                  class="comparison-icon" alt="Cross icon">
               <span class="comparison-text">Hours scrolling to find relevant posts</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/red_cross_icon.svg"
                  class="comparison-icon" alt="Cross icon">
               <span class="comparison-text">Writing every comment from scratch daily</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/red_cross_icon.svg"
                  class="comparison-icon" alt="Cross icon">
               <span class="comparison-text">Manually tracking which posts / people to engage with</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/red_cross_icon.svg"
                  class="comparison-icon" alt="Cross icon">
               <span class="comparison-text">Missing prime engagement windows</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/red_cross_icon.svg"
                  class="comparison-icon" alt="Cross icon">
               <span class="comparison-text">Inconsistent commenting schedule and flat visibility</span>
            </div>
         </div>
      </div>

      <div class="comparison-vs">VS</div>

      <div class="comparison-card highlight">
         <div class="comparison-title comparison-title--white">With GrowReach...</div>
         <div class="comparison-list">
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="comparison-icon" alt="Check icon">
               <span class="comparison-text">Finds high relevance posts for you in seconds</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="comparison-icon" alt="Check icon">
               <span class="comparison-text">Drafts contextual comments that match your voice</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="comparison-icon" alt="Check icon">
               <span class="comparison-text">Smart targeting by keywords & creators</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="comparison-icon" alt="Check icon">
               <span class="comparison-text">Keeps engagement active while you sleep</span>
            </div>
            <div class="comparison-item">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/green_check_icon.svg"
                  class="comparison-icon" alt="Check icon">
               <span class="comparison-text">Delivers consistent daily comment activity</span>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- What GrowReach Does Section -->
<section class="section" id="what-growreach-does">
   <div class="section-badge"><?php echo esc_html(get_field('hp_what_does_badge') ?: 'What Growreach Does?'); ?></div>
   <h2 class="section-title section-title--long">
      <?php echo esc_html(get_field('hp_what_does_title') ?: 'From your targets to your best comment opportunities'); ?>
   </h2>
   <p class="section-subtitle">
      <?php echo esc_html(get_field('hp_what_does_subtitle') ?: 'You define who and what matters. GrowReach scans LinkedIn, scores every opportunity, and surfaces the highest impact posts for you to comment on.'); ?>
   </p>

   <div class="workflow-image-container desktop-only">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/what_growreach_does_image.webp"
         alt="What GrowReach Does workflow" class="workflow-image">
   </div>
   <div class="workflow-image-container mobile-only">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/what_growreach_does_image_mobile.webp"
         alt="What GrowReach Does workflow" class="workflow-image">
   </div>

   <div class="workflow-steps-grid">
      <div class="workflow-step-card">
         <div class="workflow-step-icon">
            <img
               src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/what_growreach_does_arrow_image.webp"
               alt="Target">
         </div>
         <h3 class="workflow-step-title">Set Who And What To Watch</h3>
         <p class="workflow-step-desc">Add creator lists, keywords, industries, and engagement signals that describe
            your ideal buyers.</p>
      </div>
      <div class="workflow-step-card">
         <div class="workflow-step-icon">
            <img
               src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/what_growreach_does_lup_image.webp"
               alt="Search">
         </div>
         <h3 class="workflow-step-title">GrowReach Finds Top Posts</h3>
         <p class="workflow-step-desc">GrowReach scans LinkedIn, understands roles and context, scores each post, and
            matches the best ones to your ICP.</p>
      </div>
      <div class="workflow-step-card">
         <div class="workflow-step-icon">
            <img
               src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/what_growreach_does_chat_image.webp"
               alt="Chat">
         </div>
         <h3 class="workflow-step-title">You Show Up In The Right Threads</h3>
         <p class="workflow-step-desc">Review a prioritized queue with suggested comments, then approve or let
            trusted streams run in auto mode.</p>
      </div>
   </div>
</section>

<!-- How Growreach Works Section -->
<section class="section" id="how-growreach-works">
   <div class="section-badge">How Growreach Works?</div>
   <h2 class="section-title section-title--long">Turn your targets into a daily queue of high-impact comments</h2>
   <p class="section-subtitle">
      Connect your profile, define who you care about, set up your persona, and GrowReach scores every opportunity so
      you can review, post, and learn in minutes.
   </p>

   <div class="how-it-works-grid">
      <!-- Row 1: Step 1 (Big) & Step 2 (Small) -->
      <div class="how-it-works-item-group">
         <div class="how-it-works-card how-it-works-card--big">
            <span class="step-badge">Step 1</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-1">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_1.webp"
                  alt="Step 1" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">Connect Your LinkedIn Account</h3>
               <p class="how-it-works-desc">Connect your LinkedIn profile to GrowReach so it can post comments for
                  you
                  and measure their impact, while staying within safe activity limits.</p>
            </div>
         </div>
         <div class="how-it-works-card how-it-works-card--small">
            <span class="step-badge">Step 2</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-2">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_2.webp"
                  alt="Step 2" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">Define Creator Targets</h3>
               <p class="how-it-works-desc">Add the creators you're already following so GrowReach can watch their
                  posts
                  for you.</p>
            </div>
         </div>
      </div>

      <!-- Row 2: Step 3 (Small) & Step 4 (Big) -->
      <div class="how-it-works-item-group">
         <div class="how-it-works-card how-it-works-card--small">
            <span class="step-badge">Step 3</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-3">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_3.webp"
                  alt="Step 3" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">Define Keyword Targets</h3>
               <p class="how-it-works-desc">Listen for keywords & topics that map to your ICP & offers so the engine
                  only surfaces relevant conversations.</p>
            </div>
         </div>
         <div class="how-it-works-card how-it-works-card--big">
            <span class="step-badge">Step 4</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-4">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_4.webp"
                  alt="Step 4" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">Set Up Your Commenting Persona</h3>
               <p class="how-it-works-desc">Tell GrowReach your role, industry, experience, and background so every
                  AI-generated comment sounds like you, matches your expertise, and lands credibly with buyers.</p>
            </div>
         </div>
      </div>

      <!-- Row 3: Step 5 (Big) & Step 6 (Small) -->
      <div class="how-it-works-item-group">
         <div class="how-it-works-card how-it-works-card--big">
            <span class="step-badge">Step 5</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-5">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_5.webp"
                  alt="Step 5" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">GrowReach Scores Every Post For You</h3>
               <p class="how-it-works-desc">GrowReach scans those feeds 24/7, understands roles and context, and
                  scores
                  each post by its likelihood to generate meaningful visibility with your ICP.</p>
            </div>
         </div>
         <div class="how-it-works-card how-it-works-card--big">
            <span class="step-badge">Step 6</span>
            <div class="how-it-works-img-container how-it-works-img-container--step-6">
               <img
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/how_growreach_works_step_6.webp"
                  alt="Step 6" class="how-it-works-image">
            </div>
            <div class="how-it-works-info-container">
               <h3 class="how-it-works-title">Review And Post In Minutes</h3>
               <p class="how-it-works-desc">Open a clear daily queue of high-scoring posts with AI-suggested
                  comments,
                  make quick edits if needed, then approve to publish directly to LinkedIn.</p>
            </div>
         </div>
      </div>
   </div>
</section>


<!-- Green CTA Section -->
<section class="section">
   <div class="final-cta-container">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/growreach_blue_logo.svg"
         alt="GrowReach Logo" class="final-cta-logo">
      <h2 class="final-cta-title">
         <?php echo wp_kses_post(get_field('hp_green_cta_title') ?: 'Ready to turn comments into consistent inbound leads?'); ?>
      </h2>
      <p class="final-cta-subtitle">
         <?php echo esc_html(get_field('hp_green_cta_subtitle') ?: 'Join users who replaced cold outreach with strategic, AI-powered commenting. Let GrowReach find the right threads, write with your voice, and compound your visibility.'); ?>
      </p>
      <div class="final-cta-buttons">
         <button class="btn btn-white" onclick="handleStartTrial()">Start 14-Day Free Trial <img
               src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/blue_arrow_icon.svg"
               alt="GrowReach Logo" class="btn-icon"></button>
         <button class="btn btn-outline-white" onclick="handleWatchDemo()">Schedule a Demo</button>
      </div>
   </div>
</section>

<!-- Feature Tabs Section -->
<section class="section" id="feature-tabs" style="overflow: hidden;">
   <div class="section-badge">Features</div>
   <h2 class="section-title section-title--long">Everything you need to turn daily comments into a growth system
   </h2>
   <p class="section-subtitle">
      GrowReach combines smart discovery, safe automation, precise targeting, and clear analytics so you can scale
      meaningful commenting without losing your voice
   </p>

   <div class="tabs-navigation">
      <button class="tab-btn active" onclick="switchFeatureTab(0)">Auto-Commenting</button>
      <button class="tab-btn" onclick="switchFeatureTab(1)">Creator Targeting</button>
      <button class="tab-btn" onclick="switchFeatureTab(2)">Keyword Targeting</button>
      <button class="tab-btn" onclick="switchFeatureTab(3)">Analytics & Insights</button>
      <button class="tab-btn" onclick="switchFeatureTab(4)">Boost Post</button>
   </div>

   <div class="feature-slider-container">
      <div class="feature-slider-track" id="featureSliderTrack">
         <!-- Card 0 -->
         <div class="feature-slide active-slide">
            <div class="feature-slide-content">
               <div class="feature-slide-text">
                  <h3 class="feature-slide-title">Auto-Commenting</h3>
                  <p class="feature-slide-desc">Generate and publish thoughtful comments automatically, using an AI
                     model tuned to your tone, expertise, and boundaries so nothing feels spammy or off-brand.</p>
                  <button class="btn btn-primary" style="width: fit-content;">Explore Feature</button>
               </div>
               <div class="feature-slide-img-box">
                  <img
                     src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/features_auto_commenting.webp"
                     alt="Auto-commenting" class="feature-slide-img">
               </div>
            </div>
         </div>
         <!-- Card 1 -->
         <div class="feature-slide">
            <div class="feature-slide-content">
               <div class="feature-slide-text">
                  <h3 class="feature-slide-title">Creator Targeting</h3>
                  <p class="feature-slide-desc">Stay top of mind with the exact creators, customers, and influencers
                     your buyers already follow by automatically showing up in their high-signal threads.</p>
                  <button class="btn btn-primary" style="width: fit-content;">Explore Feature</button>
               </div>
               <div class="feature-slide-img-box">
                  <img
                     src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/features_creator_targeting.webp"
                     alt="Creator targeting" class="feature-slide-img">
               </div>
            </div>
         </div>
         <!-- Card 2 -->
         <div class="feature-slide">
            <div class="feature-slide-content">
               <div class="feature-slide-text">
                  <h3 class="feature-slide-title">Keyword Targeting</h3>
                  <p class="feature-slide-desc">Go beyond lists by tracking posts that mention your key topics and
                     problems, so you keep appearing in conversations your future customers are already having.</p>
                  <button class="btn btn-primary" style="width: fit-content;">Explore Feature</button>
               </div>
               <div class="feature-slide-img-box">
                  <img
                     src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/features_keyword_targeting.webp"
                     alt="Keyword targeting" class="feature-slide-img">
               </div>
            </div>
         </div>
         <!-- Card 3 -->
         <div class="feature-slide">
            <div class="feature-slide-content">
               <div class="feature-slide-text">
                  <h3 class="feature-slide-title">Analytics & Insights</h3>
                  <p class="feature-slide-desc">Track impressions, engagement flow, and audience growth with
                     real-time analytics to ensure your commenting strategy delivers measurable pipeline results.</p>
                  <button class="btn btn-primary" style="width: fit-content;">Explore Feature</button>
               </div>
               <div class="feature-slide-img-box">
                  <img
                     src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/features_analytics_insights.webp"
                     alt="Analytics & Insights" class="feature-slide-img">
               </div>
            </div>
         </div>
         <!-- Card 4 -->
         <div class="feature-slide">
            <div class="feature-slide-content">
               <div class="feature-slide-text">
                  <h3 class="feature-slide-title">Boost Post</h3>
                  <p class="feature-slide-desc">Feature allows you to increase engagement on a specific LinkedIn post
                     by automatically adding comments and interactions through GrowReach in a controlled and safe
                     way.</p>
                  <button class="btn btn-primary" style="width: fit-content;">Explore Feature</button>
               </div>
               <div class="feature-slide-img-box">
                  <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/features_boost_post.webp"
                     alt="Boost post" class="feature-slide-img">
               </div>
            </div>
         </div>
      </div>
   </div>
</section>

<!-- Testimonial Section -->
<section class="section testimonial-section" id="testimonials">
   <div class="section-badge"><?php echo esc_html(get_field('hp_testi_badge') ?: 'Testimonials'); ?></div>
   <h2 class="section-title section-title--long">
      <?php echo esc_html(get_field('hp_testi_title') ?: 'Real journeys. Real people. Real success'); ?>
   </h2>
   <p class="section-subtitle">
      See how people like you turned consistent engagement into inbound pipeline using GrowReach – in their own words,
      with real results attached.
   </p>

   <div class="testimonial-slider-wrapper">
      <div class="testimonial-track" id="testimonialTrack">

         <!-- Card 1 -->
         <div class="testimonial-card t-active" data-index="0" onclick="testimonialGoTo(0)">
            <div class="testimonial-video-box">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/testimonial_person_1.webp"
                  alt="Cameron Williamson" class="testimonial-thumbnail" id="tThumb0">
               <div class="testimonial-overlay" id="tOverlay0"></div>
               <button class="testimonial-play-btn" id="tPlay0" onclick="playTestimonial(event, 0)"
                  aria-label="Play video">
                  <svg viewBox="0 0 24 24">
                     <polygon points="5,3 19,12 5,21" />
                  </svg>
               </button>
               <video class="testimonial-video-el" id="tVideo0"
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/sample_testimonial_video.mp4"
                  controls></video>
            </div>
            <div class="testimonial-info">
               <div class="testimonial-name">Cameron Williamson</div>
               <div class="testimonial-role">Marketing Director</div>
            </div>
         </div>

         <!-- Card 2 -->
         <div class="testimonial-card" data-index="1" onclick="testimonialGoTo(1)">
            <div class="testimonial-video-box">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/testimonial_person_2.webp"
                  alt="Jacob Jones" class="testimonial-thumbnail" id="tThumb1">
               <div class="testimonial-overlay" id="tOverlay1"></div>
               <button class="testimonial-play-btn" id="tPlay1" onclick="playTestimonial(event, 1)"
                  aria-label="Play video">
                  <svg viewBox="0 0 24 24">
                     <polygon points="5,3 19,12 5,21" />
                  </svg>
               </button>
               <video class="testimonial-video-el" id="tVideo1"
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/sample_testimonial_video.mp4"
                  controls></video>
            </div>
            <div class="testimonial-info">
               <div class="testimonial-name">Jacob Jones</div>
               <div class="testimonial-role">Growth Manager</div>
            </div>
         </div>

         <!-- Card 3 -->
         <div class="testimonial-card" data-index="2" onclick="testimonialGoTo(2)">
            <div class="testimonial-video-box">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/testimonial_person_3.webp"
                  alt="Jenny Wilson" class="testimonial-thumbnail" id="tThumb2">
               <div class="testimonial-overlay" id="tOverlay2"></div>
               <button class="testimonial-play-btn" id="tPlay2" onclick="playTestimonial(event, 2)"
                  aria-label="Play video">
                  <svg viewBox="0 0 24 24">
                     <polygon points="5,3 19,12 5,21" />
                  </svg>
               </button>
               <video class="testimonial-video-el" id="tVideo2"
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/sample_testimonial_video.mp4"
                  controls></video>
            </div>
            <div class="testimonial-info">
               <div class="testimonial-name">Jenny Wilson</div>
               <div class="testimonial-role">Sales Executive</div>
            </div>
         </div>

         <!-- Card 4 -->
         <div class="testimonial-card" data-index="3" onclick="testimonialGoTo(3)">
            <div class="testimonial-video-box">
               <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/testimonial_person_4.webp"
                  alt="Jenny Wilson" class="testimonial-thumbnail" id="tThumb3 ">
               <div class="testimonial-overlay" id="tOverlay3"></div>
               <button class="testimonial-play-btn" id="tPlay3" onclick="playTestimonial(event, 3)"
                  aria-label="Play video">
                  <svg viewBox="0 0 24 24">
                     <polygon points="5,3 19,12 5,21" />
                  </svg>
               </button>
               <video class="testimonial-video-el" id="tVideo3"
                  src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/sample_testimonial_video.mp4"
                  controls></video>
            </div>
            <div class="testimonial-info">
               <div class="testimonial-name">Jenny Wilson</div>
               <div class="testimonial-role">Sales Executive</div>
            </div>
         </div>

      </div>
   </div>

   <div class="testimonial-nav">
      <button class="t-nav-btn prev" onclick="testimonialPrev()">
         <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="15,18 9,12 15,6" />
         </svg>
         Previous
      </button>
      <button class="t-nav-btn next" onclick="testimonialNext()">
         Next
         <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="9,6 15,12 9,18" />
         </svg>
      </button>
   </div>
</section>

<!-- FAQ Section -->
<section class="section faq-section" id="faq">
   <div class="section-badge"><?php echo esc_html(get_field('hp_faq_badge') ?: 'FAQs'); ?></div>
   <h2 class="section-title">Frequently Asked Questions</h2>
   <p class="section-subtitle">
      <?php echo esc_html(get_field('hp_faq_subtitle') ?: 'Everything you need to know about GrowReach'); ?>
   </p>

   <div class="faq-container">

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            Is GrowReach safe to use with my LinkedIn account?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            How quickly will I see results?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            Can I customize what GrowReach does on my behalf?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            What happens if I want to cancel my subscription?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            Does GrowReach work for all industries?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

      <div class="faq-item">
         <button class="faq-question" onclick="toggleFaq(this)">
            How is this different from other LinkedIn automation tools?
            <svg class="faq-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <polyline points="6,9 12,15 18,9" />
            </svg>
         </button>
         <div class="faq-answer">
            <p>Most users start seeing increased engagement within the first week. Significant growth in connections
               and profile views typically occurs within 30 days. Results vary based on your industry, content
               quality, and engagement settings.</p>
         </div>
      </div>

   </div>
</section>

<!-- Blue CTA Section -->
<section class="blue-cta-section" id="blue-cta">
   <div class="blue-glow-bg"></div>
   <div class="blue-cta-container">
      <div class="blue-cta-logo">
         <img src="<?php echo get_template_directory_uri(); ?>/assets/images/homepage/growreach_white_logo.svg"
            alt="GrowReach Logo">
      </div>
      <h2 class="blue-cta-title">
         <?php echo esc_html(get_field('hp_blue_cta_title') ?: 'Ready to Transform Your LinkedIn Presence?'); ?>
      </h2>
      <p class="blue-cta-subtitle">
         <?php echo esc_html(get_field('hp_blue_cta_subtitle') ?: 'Join thousands of professionals who are growing their network and influence with GrowReach. Start your free trial today.'); ?>
      </p>
      <div class="blue-cta-buttons">
         <button class="btn-blue-cta-primary" onclick="handleStartTrial()">
            Start 14-Day Free Trial
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
               <line x1="5" y1="12" x2="19" y2="12" />
               <polyline points="12,5 19,12 12,19" />
            </svg>
         </button>
         <button class="btn-blue-cta-outline" onclick="handleWatchDemo()">Schedule a Demo</button>
      </div>
   </div>
</section>

<!-- Footer -->
<?php get_footer(); ?>