<?php

/**
 * Single Post Template
 * Uses header-article.php and footer-article.php
 * Structure matches playground/article.html exactly
 */

get_header();

while (have_posts()):
   the_post();

   // Get author data
   $author_id = get_the_author_meta('ID');
   $author_name = get_the_author();
   $author_url = get_author_posts_url($author_id);
   $author_bio = get_the_author_meta('description');
   $author_role = get_the_author_meta('title'); // Set via "Display name publicly as" or a custom field
   $author_avatar = get_avatar_url($author_id, ['size' => 200]);
   $author_linkedin = get_the_author_meta('linkedin');
   $author_twitter = get_the_author_meta('twitter');

   // Get category
   $categories = get_the_category();
   $primary_category = !empty($categories) ? $categories[0]->name : 'Article';

   // Get reading time
   $content = get_the_content();
   $word_count = str_word_count(strip_tags($content));
   $reading_time = max(1, ceil($word_count / 200));

   // Get ACF fields
   $hero_short_desc = get_field('hero_short_desc', get_the_ID());
   $hero_badge = get_field('hero_badge', get_the_ID());
   $hero_highlights_title = get_field('post_highlights_title', get_the_ID());
   $hero_highlights_content = get_field('post_highlights_content', get_the_ID());

   // FAQ section
   $faq_enable = get_field('faq_enable', get_the_ID());
   $faq_title = get_field('faq_title', get_the_ID()) ?: 'Frequently Asked Questions';
   $faq_items = get_field('faq_items', get_the_ID()) ?: [];

   // CTA section
   $cta_enable = get_field('cta_enable', get_the_ID());
   $cta_title = get_field('cta_title', get_the_ID());
   $cta_subtitle = get_field('cta_subtitle', get_the_ID());
   $cta_primary_text = get_field('cta_primary_text', get_the_ID());
   $cta_primary_url = get_field('cta_primary_url', get_the_ID());
   $cta_secondary_text = get_field('cta_secondary_text', get_the_ID());
   $cta_secondary_url = get_field('cta_secondary_url', get_the_ID());
   ?>

   <!-- Article Hero -->
   <section class="article-hero">
      <div class="container">
         <span class="article-category"><?php echo esc_html($hero_badge); ?></span>
         <h1 class="article-title"><?php the_title(); ?></h1>
         <p class="article-subtitle"><?php echo esc_html($hero_short_desc); ?></p>
         <div class="article-meta">
            <div class="meta-item">
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
               </svg>
               <span>By <a href="<?php echo esc_url($author_url); ?>"
                     style="color:inherit;text-decoration:none;"><?php echo esc_html($author_name); ?></a></span>
            </div>
            <div class="meta-item">
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                  <line x1="16" y1="2" x2="16" y2="6"></line>
                  <line x1="8" y1="2" x2="8" y2="6"></line>
                  <line x1="3" y1="10" x2="21" y2="10"></line>
               </svg>
               <span><?php the_date(); ?></span>
            </div>
            <div class="meta-item">
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <polyline points="12 6 12 12 16 14"></polyline>
               </svg>
               <span><?php echo esc_html($reading_time); ?> min read</span>
            </div>
            <div class="meta-share">
               <span class="meta-share-label">Share:</span>
               <a href="#" target="_blank" rel="noopener" class="meta-share-btn" id="share-linkedin"
                  aria-label="Share on LinkedIn">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                     <path
                        d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                  </svg>
               </a>
               <a href="#" target="_blank" rel="noopener" class="meta-share-btn" id="share-twitter"
                  aria-label="Share on X">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16" height="16">
                     <path
                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                  </svg>
               </a>
            </div>
         </div>
      </div>
   </section>

   <!-- Article Layout: Main content + TOC Sidebar -->
   <div class="article-layout">

      <!-- Main Content Column -->
      <div class="article-main">

         <!-- Table of Contents (inline on mobile) -->
         <nav class="toc toc-mobile" aria-label="Table of contents">
            <h2 class="toc-title">
               <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="8" y1="6" x2="21" y2="6"></line>
                  <line x1="8" y1="12" x2="21" y2="12"></line>
                  <line x1="8" y1="18" x2="21" y2="18"></line>
                  <line x1="3" y1="6" x2="3.01" y2="6"></line>
                  <line x1="3" y1="12" x2="3.01" y2="12"></line>
                  <line x1="3" y1="18" x2="3.01" y2="18"></line>
               </svg>
               Table of Contents
            </h2>
            <ul class="toc-list" id="toc-list-mobile"></ul>
         </nav>

         <div class="bottom-line">
            <div class="bottom-line-label"><?php echo esc_html($hero_highlights_title); ?></div>
            <p><?php echo wp_kses_post($hero_highlights_content); ?></p>
         </div>

         <!-- Article Content from WordPress Editor -->
         <article class="article-content" id="article-content">
            <?php the_content(); ?>

            <?php if ($faq_enable && !empty($faq_items)): ?>
               <section id="faq" class="faq-section">
                  <h2 class="faq-title"><?php echo esc_html($faq_title); ?></h2>
                  <?php foreach ($faq_items as $item): ?>
                     <div class="faq-item">
                        <div class="faq-question">
                           <span><?php echo esc_html($item['question']); ?></span>
                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <polyline points="6 9 12 15 18 9"></polyline>
                           </svg>
                        </div>
                        <div class="faq-answer">
                           <div class="faq-answer-content">
                              <p><?php echo wp_kses_post($item['answer']); ?></p>
                           </div>
                        </div>
                     </div>
                  <?php endforeach; ?>
               </section>
            <?php endif; ?>

            <?php if ($cta_enable): ?>
               <section class="cta-section">
                  <h2><?php echo esc_html($cta_title); ?></h2>
                  <?php if ($cta_subtitle): ?>
                     <p><?php echo esc_html($cta_subtitle); ?></p>
                  <?php endif; ?>
                  <div class="cta-buttons">
                     <?php if ($cta_primary_text && $cta_primary_url): ?>
                        <a href="<?php echo esc_url($cta_primary_url); ?>" class="btn-primary">
                           <?php echo esc_html($cta_primary_text); ?>
                           <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <line x1="5" y1="12" x2="19" y2="12"></line>
                              <polyline points="12 5 19 12 12 19"></polyline>
                           </svg>
                        </a>
                     <?php endif; ?>
                     <?php if ($cta_secondary_text && $cta_secondary_url): ?>
                        <a href="<?php echo esc_url($cta_secondary_url); ?>" class="btn-secondary">
                           <?php echo esc_html($cta_secondary_text); ?>
                        </a>
                     <?php endif; ?>
                  </div>
               </section>
            <?php endif; ?>
            <!-- Author Bio -->
            <div class="article-author">
               <div class="article-author-avatar">
                  <img src="<?php echo esc_url($author_avatar); ?>" alt="<?php echo esc_attr($author_name); ?>">
               </div>
               <div class="article-author-info">
                  <p class="article-author-label">Written by</p>
                  <a href="<?php echo esc_url($author_url); ?>"
                     class="article-author-name"><?php echo esc_html($author_name); ?></a>
                  <?php if ($author_role): ?>
                     <p class="article-author-role"><?php echo esc_html($author_role); ?></p>
                  <?php endif; ?>
                  <?php if ($author_bio): ?>
                     <p class="article-author-bio"><?php echo esc_html($author_bio); ?></p>
                  <?php endif; ?>
                  <div class="article-author-socials">
                     <?php if ($author_linkedin): ?>
                        <a href="<?php echo esc_url($author_linkedin); ?>" target="_blank" rel="noopener" class="social-link"
                           aria-label="LinkedIn">
                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18"
                              height="18">
                              <path
                                 d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                           </svg>
                        </a>
                     <?php endif; ?>
                     <?php if ($author_twitter): ?>
                        <a href="<?php echo esc_url($author_twitter); ?>" target="_blank" rel="noopener" class="social-link"
                           aria-label="X (Twitter)">
                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18"
                              height="18">
                              <path
                                 d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                           </svg>
                        </a>
                     <?php endif; ?>
                  </div>
               </div>
            </div>

            <!-- Bottom Share -->
            <div class="article-share">
               <p class="article-share-label">Share this article</p>
               <div class="article-share-btns">
                  <a href="#" target="_blank" rel="noopener" class="article-share-btn" id="bottom-share-linkedin">
                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18"
                        height="18">
                        <path
                           d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                     </svg>
                     Share on LinkedIn
                  </a>
                  <a href="#" target="_blank" rel="noopener" class="article-share-btn" id="bottom-share-twitter">
                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="18"
                        height="18">
                        <path
                           d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                     </svg>
                     Share on X
                  </a>
               </div>
            </div>

            <!-- Related Articles -->
            <?php
            $related = new WP_Query([
               'post_type' => 'post',
               'posts_per_page' => 3,
               'post__not_in' => [get_the_ID()],
               'cat' => !empty($categories) ? $categories[0]->term_id : '',
            ]);
            if ($related->have_posts()):
               ?>
               <div class="related-section">
                  <h3 class="related-title">Related Articles</h3>
                  <div class="related-grid">
                     <?php while ($related->have_posts()):
                        $related->the_post(); ?>
                        <a href="<?php the_permalink(); ?>" class="related-card">
                           <?php if (has_post_thumbnail()): ?>
                              <img src="<?php the_post_thumbnail_url('medium'); ?>" alt="<?php the_title_attribute(); ?>"
                                 class="related-card-image">
                           <?php else: ?>
                              <div class="related-card-image" style="background: var(--bg-card-hover);"></div>
                           <?php endif; ?>
                           <div class="related-card-body">
                              <?php
                              $cats = get_the_category();
                              if (!empty($cats)):
                                 ?>
                                 <p class="related-card-category"><?php echo esc_html($cats[0]->name); ?></p>
                              <?php endif; ?>
                              <h4 class="related-card-title"><?php the_title(); ?></h4>
                              <p class="related-card-meta"><?php echo esc_html(get_the_date()); ?></p>
                           </div>
                        </a>
                     <?php endwhile; ?>
                  </div>
               </div>
            <?php endif;
            wp_reset_postdata(); ?>
         </article>


      </div><!-- end article-main -->

      <!-- TOC Sidebar -->
      <div class="sidebar-right">

         <!-- Sticky TOC — must come first in DOM for sticky to work -->
         <div class="toc-sticky">
            <nav class="toc toc-desktop" aria-label="Table of contents">
               <h2 class="toc-title">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                     <line x1="8" y1="6" x2="21" y2="6"></line>
                     <line x1="8" y1="12" x2="21" y2="12"></line>
                     <line x1="8" y1="18" x2="21" y2="18"></line>
                     <line x1="3" y1="6" x2="3.01" y2="6"></line>
                     <line x1="3" y1="12" x2="3.01" y2="12"></line>
                     <line x1="3" y1="18" x2="3.01" y2="18"></line>
                  </svg>
                  Contents
               </h2>
               <ul class="toc-list" id="toc-list-desktop"></ul>
            </nav>
         </div>

         <!-- Author Box — DOM is after TOC, but CSS order puts it visually above -->
         <div class="author-box">
            <p class="author-box-label">Written by</p>
            <a href="<?php echo esc_url($author_url); ?>" class="author-box-name"><?php echo esc_html($author_name); ?></a>
            <?php if ($author_bio): ?>
               <p class="author-box-bio"><?php echo esc_html(wp_trim_words($author_bio, 20)); ?></p>
            <?php endif; ?>
            <div class="sidebar-share">
               <span class="sidebar-share-label">Share this article</span>
               <div class="sidebar-share-btns">
                  <a href="#" target="_blank" rel="noopener" class="sidebar-share-btn" id="sidebar-share-linkedin"
                     aria-label="Share on LinkedIn">
                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16"
                        height="16">
                        <path
                           d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                     </svg>
                     LinkedIn
                  </a>
                  <a href="#" target="_blank" rel="noopener" class="sidebar-share-btn" id="sidebar-share-twitter"
                     aria-label="Share on X">
                     <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" width="16"
                        height="16">
                        <path
                           d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                     </svg>
                     X
                  </a>
               </div>
            </div>
         </div>

      </div><!-- end sidebar-right -->

   </div><!-- end article-layout -->

   <script>
      /**
       * Build Table of Contents from article headings
       * Populates both mobile (#toc-list-mobile) and desktop (#toc-list-desktop) TOC
       */
      (function () {
         const articleContent = document.getElementById('article-content');
         if (!articleContent) return;

         const headings = articleContent.querySelectorAll('h2, h3');
         if (headings.length === 0) return;

         const items = [];
         headings.forEach((heading, index) => {
            if (!heading.id) {
               heading.id = 'section-' + index;
            }
            const level = heading.tagName.toLowerCase();
            const text = heading.textContent.trim();
            items.push({
               id: heading.id,
               text,
               level
            });
         });

         function buildTocHtml(items) {
            let html = '';
            let lastH2Html = '';
            let openSubList = false;

            items.forEach(item => {
               if (item.level === 'h3') {
                  if (!openSubList) {
                     lastH2Html += `<ul class="toc-list sub-items">`;
                     openSubList = true;
                  }
                  lastH2Html += `<li><a href="#${item.id}">${item.text}</a></li>`;
               } else {
                  if (openSubList) {
                     lastH2Html += `</ul>`;
                     html += `<li>${lastH2Html}</li>`;
                     lastH2Html = '';
                     openSubList = false;
                  } else if (lastH2Html) {
                     html += `<li>${lastH2Html}</li>`;
                     lastH2Html = '';
                  }
                  lastH2Html = `<a href="#${item.id}">${item.text}</a>`;
               }
            });

            if (openSubList) {
               lastH2Html += `</ul>`;
            }
            if (lastH2Html) {
               html += `<li>${lastH2Html}</li>`;
            }

            return html;
         }

         const tocMobile = document.getElementById('toc-list-mobile');
         const tocDesktop = document.getElementById('toc-list-desktop');
         if (tocMobile) tocMobile.innerHTML = buildTocHtml(items);
         if (tocDesktop) tocDesktop.innerHTML = buildTocHtml(items);
      })();
   </script>

<?php endwhile; ?>

<?php get_footer(); ?>