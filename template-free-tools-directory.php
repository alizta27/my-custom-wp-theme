<?php
/*
Template Name: Free Tools Hub Page Layout
*/
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('gr-tools-directory-style', get_template_directory_uri() . '/assets/css/tools_dir_style.css', array(), '1.0');
});

get_header();

// ACF Fields
$hero_badge = get_field('ftd_hero_badge') ?: 'Growth Stack Toolkit';
$hero_title = get_field('ftd_hero_title') ?: 'The Free Toolkit For <br><span class="text-gradient-primary">Serious LinkedIn Growth</span>';
$hero_subtitle = get_field('ftd_hero_subtitle') ?: 'Stop leaving money on the table. Discover the free utility tools that the top 1% of LinkedIn creators and B2B closers use to bypass the algorithm.';

$info_heading = get_field('ftd_info_heading') ?: 'What If You Don\'t Have A GrowReach Account?';
?>

<main>
    <!-- Centered Hero Section -->
    <!-- <header class="tools-hero">
        <div class="container tools-hero-container">
            <span class="badge"><?php echo esc_html($hero_badge); ?></span>
            <h1><?php echo wp_kses_post($hero_title); ?></h1>
            <p class="subtitle tools-hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
        </div>
    </header> -->


    <header class="hero <?php echo empty($hero_image) ? 'no-image' : ''; ?>">
        <div class="container hero-container">
            <span class="badge hero-badge-item">
                <?php echo esc_html($hero_badge); ?>
            </span>
            <div class="hero-title-item" style="max-width: 940px">
                <h1>
                    <?php echo wp_kses_post($hero_title); ?>
                </h1>
            </div>

            <div class="hero-subtitle-item" style="max-width: 940px">
                <p class="subtitle">
                    <?php echo esc_html($hero_subtitle); ?>
                </p>
            </div>
        </div>
    </header>

    <!-- Tools Directory Grid -->
    <section id="all-tools" class="tools-directory-section section-bg-light">
        <div class="container">
            <div class="tools-directory-grid">
                <?php
                // Fetch free-tool pages dynamically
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

                if ($tools_query->have_posts()):
                    while ($tools_query->have_posts()):
                        $tools_query->the_post();
                        $tool_id = get_the_ID();
                        $url = get_permalink($tool_id);
                        $title = get_the_title($tool_id);
                        $is_popular = has_term('most-popular', 'page_category', $tool_id);
                        $img_url = get_the_post_thumbnail_url($tool_id, 'medium_large');

                        // Fallback image if no featured image is set
                        if (!$img_url) {
                            $img_url = 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80';
                        }

                        // Excerpt
                        $excerpt = get_the_excerpt($tool_id);
                        if (empty($excerpt)) {
                            // Trim content if no excerpt
                            $excerpt = wp_trim_words(get_the_content(null, false, $tool_id), 15, '...');
                        }
                        ?>
                        <a href="<?php echo esc_url($url); ?>"
                            class="tool-img-card <?php echo $is_popular ? 'is-popular-card' : ''; ?>">
                            <?php if ($is_popular): ?>
                                <span class="badge-mini">Most Popular</span>
                            <?php endif; ?>

                            <div class="tool-img-wrapper">
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr($title); ?> Image">
                            </div>
                            <div class="tool-card-content">
                                <h3><?php echo esc_html($title); ?></h3>
                                <p><?php echo esc_html($excerpt); ?></p>
                                <span class="btn-outline-primary">Try Now</span>
                            </div>
                        </a>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    ?>
                    <p style="text-align:center; width:100%; grid-column: 1 / -1; color: var(--text-muted);">No free tools
                        found. Please add pages to the "free-tools" category.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Info Blocks Section -->
    <section class="info-blocks-section bg-very-light">
        <div class="container content-centered-header">
            <h2><?php echo esc_html($info_heading); ?></h2>
            <div class="info-blocks-grid info-block-grid-modified">
                <?php
                if (have_rows('ftd_info_blocks')):
                    while (have_rows('ftd_info_blocks')):
                        the_row();
                        $icon = get_sub_field('icon');
                        $card_title = get_sub_field('title');
                        $description = get_sub_field('description');
                        ?>
                        <div class="info-block-card">
                            <div class="info-block-icon"><?php echo esc_html($icon); ?></div>
                            <h3><?php echo esc_html($card_title); ?></h3>
                            <p><?php echo esc_html($description); ?></p>
                        </div>
                        <?php
                    endwhile;
                else:
                    // Fallback Default Content
                    ?>
                    <div class="info-block-card">
                        <div class="info-block-icon">⏳</div>
                        <h3>Limited Time</h3>
                        <p>You waste hours copying, pasting, and manually managing your outreach campaigns without proper
                            automation.</p>
                    </div>
                    <div class="info-block-card">
                        <div class="info-block-icon">📉</div>
                        <h3>Lower Engagement</h3>
                        <p>Without automated first-comments and targeted interactions, your posts fail to escape the
                            standard feed algorithms.</p>
                    </div>
                    <div class="info-block-card">
                        <div class="info-block-icon">❌</div>
                        <h3>Missed Leads</h3>
                        <p>Inconsistent follow-ups mean potential prospects slip through the cracks, lowering your total
                            conversions.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Value CTA Section (Standardized Component) -->
    <?php
    get_template_part('component/massive-cta/massive-cta', null, [
        'eyebrow' => 'STOP DOING THINGS THE HARD WAY',
        'heading' => 'Save time on everyday tasks with simple, powerful tools.',
        'desc' => 'Explore a growing collection of free tools designed to help you work faster, solve problems, and get more done without unnecessary complexity.',
        'btn1_text' => 'Get Started for Free',
        'btn1_link' => 'https://dashboard.growreach.app/start',
        'btn2_text' => 'See Plans & Pricing',
        'btn2_link' => home_url('/pricing')
    ]);
    ?>

    <!-- FAQ Section -->
    <?php
    $faq_items = [];
    if (have_rows('ftd_faqs')) {
        while (have_rows('ftd_faqs')) {
            the_row();
            $faq_items[] = [
                'question' => get_sub_field('question'),
                'answer' => get_sub_field('answer'),
            ];
        }
    } else {
        // Fallback Default Content
        $faq_items = [
            [
                'question' => "Are all these tools completely free to use?",
                'answer' => "Absolutely. Our standalone utility utilities are permanently free, built specifically to empower creators and sales pros who might not be ready for a full automation suite yet."
            ],
            [
                'question' => "Do I need to download a Chrome extension?",
                'answer' => "No. These free tools are web-based utilities. Our full automation platform is completely cloud-based as well, meaning your computer doesn't need to be awake for the automation to run."
            ]
        ];
    }

    get_template_part('component/faq-section/faq-section', null, [
        'heading' => get_field('ftd_faq_heading') ?: 'Frequently Asked Questions',
        'items' => $faq_items,
    ]);
    ?>

    <!-- Bottom CTA Banner (Standardized Component) -->
    <?php
    get_template_part('component/cta-banner/cta-banner', null, [
        'heading' => 'Ready to get more done in less time?',
        'desc' => 'Discover simple, fast, and free tools to help you complete tasks, solve problems, and move forward without friction.',
        'btn1_text' => 'Get Started for Free',
        'btn1_link' => 'https://dashboard.growreach.app/start',
        'btn2_text' => 'See Plans & Pricing',
        'btn2_link' => home_url('/pricing')
    ]);
    ?>

</main>

<?php get_footer(); ?>