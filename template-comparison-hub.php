<?php

/**
 * Template Name: Comparison Hub Page Layout
 */
get_header(); ?>

<main>

    <!-- Hero Section -->
    <section class="hub-hero">
        <div class="container">
            <span class="badge"><?php echo esc_html(get_field('hub_hero_badge') ?: 'Compare and Switch'); ?></span>
            <h1><?php echo esc_html(get_field('hub_hero_title') ?: 'GrowReach vs The Alternatives'); ?></h1>
            <p><?php echo esc_html(get_field('hub_hero_subtitle') ?: 'See exactly why top LinkedIn creators, agencies, and sales teams are switching to GrowReach. We\'ve broken down how we compare against the industry\'s biggest names.'); ?></p>
        </div>
    </section>

    <!-- Trust Bar -->
    <section class="container">
        <div class="trust-bar">
            <div class="trust-item"><i class="fas fa-shield-halved"></i> <?php echo esc_html(get_field('hub_trust_1') ?: 'Enterprise-Grade Safety'); ?></div>
            <div class="trust-item"><i class="fas fa-cloud"></i> <?php echo esc_html(get_field('hub_trust_2') ?: '100% Cloud-Based'); ?></div>
            <div class="trust-item"><i class="fas fa-headset"></i> <?php echo esc_html(get_field('hub_trust_3') ?: '24/7 Live Support'); ?></div>
            <div class="trust-item"><i class="fas fa-bolt"></i> <?php echo esc_html(get_field('hub_trust_4') ?: 'Setup in 5 Minutes'); ?></div>
        </div>
    </section>

    <!-- Comparison Grid -->
    <section class="container">
        <div class="hub-grid">

            <?php
            // ── Dynamic Competitor Cards ──────────────────────────────────────────
            $comp_pages = new WP_Query([
                'post_type' => 'page',
                'post_status' => 'publish',
                'posts_per_page' => -1,
                'meta_key' => '_wp_page_template',
                'meta_value' => 'page-comparison.php',
                'orderby' => 'title',
                'order' => 'ASC',
            ]);

            $hub_comparisons = get_field('hub_comparisons', get_queried_object_id()) ?: [];

            // Build overrides map keyed by page_id — no name matching needed
            $overrides_by_id = [];
            if (!empty($hub_comparisons)) {
                foreach ($hub_comparisons as $row) {
                    if (!empty($row['page_id'])) {
                        $overrides_by_id[(int) $row['page_id']] = $row;
                    }
                }
            }

            $cards = [];

            if ($comp_pages->have_posts()) {
                foreach ($comp_pages->posts as $p) {
                    $title = get_the_title($p);
                    if (preg_match('/^Best\s+(.+?)\s+Alternative$/i', $title, $m)) {
                        $competitor = trim($m[1]);
                        $page_id = (int) $p->ID;
                        $overrides = $overrides_by_id[$page_id] ?? [];

                        $competitor_name  = ucwords(strtolower($competitor));
                        // Allow ACF override for name
                        if (!empty($overrides['competitor_name'])) {
                            $competitor_name = esc_html($overrides['competitor_name']);
                        }
                        $competitor_url   = get_permalink($p->ID);
                        $description      = '';
                        $competitor_price  = '';
                        $features         = [];
                        $win_message      = '';
                        $variant          = 'variant-blue';

                        // Apply overrides only for filled-in fields
                        if (!empty($overrides)) {
                            if (!empty($overrides['comparison_url'])) {
                                $competitor_url = esc_url($overrides['comparison_url']);
                            }
                            if (!empty($overrides['description'])) {
                                $description = esc_html($overrides['description']);
                            }
                            if (!empty($overrides['competitor_price'])) {
                                $competitor_price = esc_html($overrides['competitor_price']);
                            }
                            if (!empty($overrides['features'])) {
                                $features = $overrides['features'];
                            }
                            if (!empty($overrides['win_message'])) {
                                $win_message = esc_html($overrides['win_message']);
                            }
                            if (!empty($overrides['variant'])) {
                                $variant = 'variant-' . $overrides['variant'];
                            }
                        }

                        $cards[] = [
                            'competitor_name'   => $competitor_name,
                            'competitor_url'    => $competitor_url,
                            'description'        => $description,
                            'competitor_price'  => $competitor_price,
                            'features'          => $features,
                            'win_message'       => $win_message,
                            'variant'           => $variant,
                        ];
                    }
                }
            }

            if (!empty($cards)) {
                foreach ($cards as $card) {
                    $variant = $card['variant'];
                    $competitor_name = $card['competitor_name'];
                    $competitor_url  = $card['competitor_url'];
                    $description     = $card['description'];
                    $competitor_price = $card['competitor_price'];
                    $features        = $card['features'];
                    $win_message     = $card['win_message'];
            ?>
                    <div class="hub-card <?php echo $variant; ?>">
                        <div class="hub-card-header">
                            <div class="hub-card-logo-name">
                                <div class="hub-card-name">
                                    <h3 style="display: flex; align-items: center; gap: 8px;">
                                        <span style="color: var(--accent-primary);">GrowReach</span>
                                        <span style="font-size: 1rem; color: var(--text-muted); font-weight: 500;">vs</span>
                                        <?php echo $competitor_name; ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                        <div class="hub-card-body">
                            <p class="hub-card-desc"><?php echo $description; ?></p>

                            <?php if ($competitor_price): ?>
                                <div class="price-highlight">
                                    <div class="price-gr">
                                        <div class="label">GrowReach</div>
                                        <div class="amount">$29<span style="font-size:0.8rem;font-weight:400">/mo</span></div>
                                    </div>
                                    <div class="price-vs">vs</div>
                                    <div class="price-comp">
                                        <div class="label"><?php echo $competitor_name; ?></div>
                                        <div class="amount"><?php echo $competitor_price; ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($features)): ?>
                                <div class="feat-compare">
                                    <?php foreach ($features as $feat):
                                        $gr_feat = esc_html($feat['growreach_feature']);
                                        $comp_feat = esc_html($feat['competitor_feature']);
                                        $status = $feat['status'];
                                        $icon_class = ($status === 'lose') ? 'fa-times-circle' : ($status === 'neutral' ? 'fa-minus-circle' : 'fa-check-circle');
                                        $comp_icon_class = ($status === 'win') ? 'fa-check-circle' : ($status === 'neutral' ? 'fa-minus-circle' : 'fa-times-circle');
                                    ?>
                                        <div class="feat-row">
                                            <div class="feat-gr"><i class="fas <?php echo $icon_class; ?>"></i> <?php echo $gr_feat; ?></div>
                                            <div class="feat-comp<?php echo $status === 'neutral' ? ' neutral' : ''; ?>"><i class="fas <?php echo $comp_icon_class; ?>"></i> <?php echo $comp_feat; ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($win_message): ?>
                                <div class="win-strip">
                                    <i class="fas fa-trophy"></i>
                                    <?php echo $win_message; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="hub-card-footer">
                            <a href="<?php echo $competitor_url; ?>" class="btn-hub btn-outline">Read Full Comparison <i class="fas fa-arrow-right" style="margin-left:8px"></i></a>
                        </div>
                    </div>
                <?php
                }
            } else {
                ?>
                <!-- Fallback: Expandi -->
                <div class="hub-card variant-blue">
                    <div class="hub-card-header">
                        <div class="hub-card-logo-name">
                            <div class="hub-card-name">
                                <h3 style="display: flex; align-items: center; gap: 8px;">
                                    <span style="color: var(--accent-primary);">GrowReach</span>
                                    <span style="font-size: 1rem; color: var(--text-muted); font-weight: 500;">vs</span>
                                    Expandi
                                </h3>
                            </div>
                        </div>
                    </div>
                    <div class="hub-card-body">
                        <p class="hub-card-desc">Expandi is a solid tool, but it's priced at $99–$199/month for basic outreach only. GrowReach delivers more features, better safety, and 24/7 support at a fraction of the cost.</p>
                        <div class="price-highlight">
                            <div class="price-gr">
                                <div class="label">GrowReach</div>
                                <div class="amount">$29<span style="font-size:0.8rem;font-weight:400">/mo</span></div>
                            </div>
                            <div class="price-vs">vs</div>
                            <div class="price-comp">
                                <div class="label">Expandi</div>
                                <div class="amount">$99–$199<span style="font-size:0.8rem;font-weight:400">/mo</span></div>
                            </div>
                        </div>
                        <div class="feat-compare">
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> AI Comment Automation</div>
                                <div class="feat-comp"><i class="fas fa-times-circle"></i> Not available</div>
                            </div>
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> Post Boosting & Engagement</div>
                                <div class="feat-comp"><i class="fas fa-times-circle"></i> Not available</div>
                            </div>
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> Creator & Keyword Targeting</div>
                                <div class="feat-comp"><i class="fas fa-times-circle"></i> Not available</div>
                            </div>
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> Advanced Detection Avoidance</div>
                                <div class="feat-comp"><i class="fas fa-times-circle"></i> Basic protection only</div>
                            </div>
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> 24/7 Live Support</div>
                                <div class="feat-comp"><i class="fas fa-times-circle"></i> Limited hours</div>
                            </div>
                            <div class="feat-row">
                                <div class="feat-gr"><i class="fas fa-check-circle"></i> Unlimited Follow-ups</div>
                                <div class="feat-comp neutral"><i class="fas fa-minus-circle"></i> Basic outreach only</div>
                            </div>
                        </div>
                        <div class="win-strip">
                            <i class="fas fa-trophy"></i>
                            GrowReach delivers AI comment automation, post boosting, and advanced targeting that Expandi doesn't offer — at 3–6× lower cost.
                        </div>
                    </div>
                    <div class="hub-card-footer">
                        <a href="#" class="btn-hub btn-outline">Read Full Comparison <i class="fas fa-arrow-right" style="margin-left:8px"></i></a>
                    </div>
                </div>
            <?php } ?>

        </div>
    </section>

    <!-- Bottom CTA -->
    <section style="background: linear-gradient(135deg, #191BC5, #3b82f6); padding: 80px 0; text-align: center; color: white;">
        <div class="container">
            <h2 style="font-size: 2.8rem; font-weight: 800; margin-bottom: 16px; letter-spacing: -1.5px;">
                <?php echo esc_html(get_field('hub_cta_title') ?: 'Stop Paying More for Less'); ?>
            </h2>
            <p style="font-size: 1.15rem; opacity: 0.85; max-width: 600px; margin: 0 auto 32px; line-height: 1.6;">
                <?php echo esc_html(get_field('hub_cta_subtitle') ?: 'Join thousands of LinkedIn creators and sales teams who switched to GrowReach and never looked back.'); ?>
            </p>
            <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
                <a href="<?php echo esc_url(get_field('hub_cta_button_url') ?: 'https://dashboard.growreach.app'); ?>"
                    style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 16px 36px; background: white; color: #191BC5; border-radius: 12px; font-weight: 800; font-size: 1rem; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    <?php echo esc_html(get_field('hub_cta_button_text') ?: 'Start Free Trial'); ?> <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <p style="margin-top: 20px; font-size: 0.875rem; opacity: 0.6;">
                <?php echo esc_html(get_field('hub_cta_disclaimer') ?: 'No credit card required · Cancel anytime · 15-day free trial'); ?>
            </p>
        </div>
    </section>

</main>

<?php get_footer(); ?>