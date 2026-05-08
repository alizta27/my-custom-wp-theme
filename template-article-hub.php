<?php
/**
 * Template Name: Article Hub
 */
get_header(); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<main>

    <?php
    $hero_title = 'Insights & Resources';
    $hero_sub   = 'Strategies, guides, and insights to grow your LinkedIn presence the smart way.';
    $ah_title   = get_field('ah_hero_title');
    $ah_sub     = get_field('ah_hero_subtitle');
    if (!empty($ah_title) && is_string($ah_title)) { $hero_title = $ah_title; }
    if (!empty($ah_sub) && is_string($ah_sub))     { $hero_sub   = $ah_sub; }
    ?>

    <section class="article-hero">
        <div class="container">
            <h1><?php echo esc_html($hero_title); ?></h1>
            <p><?php echo esc_html($hero_sub); ?></p>
        </div>
    </section>

    <?php
    // Capture hub URL early, before any query modifies global state
    $hub_permalink = get_permalink();

    // Search: use custom param 'q' to avoid WordPress intercepting '?s=' on static pages
    $search_q = isset($_GET['q']) && is_string($_GET['q']) ? sanitize_text_field(wp_unslash($_GET['q'])) : '';

    // Pagination via WordPress's built-in paged query var
    $paged_raw = get_query_var('paged', 1);
    $paged = is_numeric($paged_raw) ? max(1, (int) $paged_raw) : 1;

    $per_page = 9;
    $raw_pp   = get_field('ah_posts_per_page');
    if (is_numeric($raw_pp)) { $per_page = max(1, (int) $raw_pp); }

    $args = array(
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $paged,
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ($search_q !== '') {
        $args['s'] = $search_q;
    }

    $query = new WP_Query($args);
    $_max  = $query->max_num_pages;
    $max_pg = is_numeric($_max) ? max(0, (int) $_max) : 0;
    ?>

    <section class="container">
        <div class="article-controls">
            <form class="article-search" method="GET" action="<?php echo esc_url($hub_permalink); ?>">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="Search articles..." value="<?php echo esc_attr($search_q); ?>">
            </form>
        </div>

        <?php if ($query->have_posts()): ?>

            <div class="article-grid">

                <?php while ($query->have_posts()):
                    $query->the_post();
                    $post_id = (int) get_the_ID();

                    $categories = get_the_category($post_id);
                    $badge = (!empty($categories) && isset($categories[0]->name)) ? esc_html($categories[0]->name) : '';

                    $thumb_url = get_the_post_thumbnail_url($post_id, 'medium_large');
                    if (!$thumb_url) {
                        $thumb_url = 'https://picsum.photos/seed/' . $post_id . '/600/400';
                    }

                    $rt_raw = growreach_reading_time($post_id);
                    $reading_time = is_numeric($rt_raw) ? (int) $rt_raw : 3;

                    $excerpt = get_the_excerpt($post_id);
                    if (trim($excerpt) === '') {
                        $excerpt = wp_trim_words(wp_strip_all_tags(get_post_field('post_content', $post_id)), 20, '...');
                    }

                    $date  = get_the_date('F j, Y', $post_id);
                    $url   = get_permalink($post_id);
                    $title = get_the_title($post_id);
                ?>
                    <a href="<?php echo esc_url($url); ?>" class="article-card">
                        <div class="article-img-wrap">
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>">
                        </div>
                        <div class="article-content">
                            <div class="article-meta-top">
                                <?php if ($badge !== ''): ?>
                                    <span class="article-badge badge-blue"><?php echo $badge; ?></span>
                                <?php endif; ?>
                                <span class="article-read-time"><?php echo esc_html($reading_time); ?> min read</span>
                            </div>
                            <h3 class="article-title"><?php echo esc_html($title); ?></h3>
                            <p class="article-excerpt"><?php echo esc_html($excerpt); ?></p>
                            <div class="article-footer"><?php echo esc_html($date); ?></div>
                        </div>
                    </a>
                <?php endwhile; ?>

            </div>

        <?php else: ?>
            <div style="text-align:center; padding:60px 0; color:var(--text-muted, #888);">
                <i class="fas fa-search" style="font-size:2rem; margin-bottom:16px; display:block;"></i>
                <p style="font-size:1.1rem;">No articles found<?php echo $search_q ? ' for "' . esc_html($search_q) . '"' : ''; ?>.</p>
                <?php if ($search_q): ?>
                    <a href="<?php echo esc_url($hub_permalink); ?>" style="color:#191BC5; margin-top:8px; display:inline-block;">Clear search &rarr;</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

    </section>

    <?php if ($max_pg > 1): ?>
    <div class="container">
        <div class="pagination">

            <?php
            $page_numbers = array();

            if ($max_pg <= 7) {
                // Few pages total — show all
                for ($j = 1; $j <= $max_pg; $j++) { $page_numbers[] = $j; }
            } else {
                $page_numbers[] = 1;

                $lo = $paged - 2;
                $hi = $paged + 2;

                // Clamp so window stays within valid range, shifting if needed
                if ($hi >= $max_pg) {
                    $hi = $max_pg - 1;
                    $lo = $max_pg - 5;
                }
                if ($lo <= 2) {
                    $lo = 2;
                    $hi = min($paged + 2, $max_pg - 1);
                }

                for ($j = $lo; $j <= $hi; $j++) {
                    $page_numbers[] = $j;
                }

                $page_numbers[] = $max_pg;
            }

            $page_numbers = array_values(array_unique($page_numbers));

            $base = rtrim($hub_permalink, '/');
            $sq   = $search_q !== '' ? '?q=' . urlencode($search_q) : '';

            $last_page = 0;
            foreach ($page_numbers as $num):
                if ($last_page > 0 && ((int) $num - (int) $last_page) > 1) {
                    echo '<span style="color:var(--text-light,#888);margin:0 4px">&#8230;</span>';
                }
                $is_current = ((int) $num === (int) $paged);
                if ($is_current) {
                    echo '<span class="page-link active">' . (int) $num . '</span>';
                } else {
                    $href = esc_url($base . '/page/' . (int) $num . '/' . $sq);
                    echo '<a href="' . $href . '" class="page-link">' . (int) $num . '</a>';
                }
                $last_page = $num;
            endforeach;
            ?>

            <?php if ((int) $paged > 1): ?>
                <a href="<?php echo esc_url($hub_permalink); ?>page/<?php echo (int) ($paged - 1); ?>/?q=<?php echo urlencode($search_q); ?>"
                   class="page-link" style="padding:0 16px;width:auto;">
                    <i class="fas fa-chevron-left" style="margin-right:6px;font-size:0.8rem;"></i> Previous
                </a>
            <?php else: ?>
                <span class="page-link disabled" style="padding:0 16px;width:auto;opacity:0.4;cursor:default;">
                    <i class="fas fa-chevron-left" style="margin-right:6px;font-size:0.8rem;"></i> Previous
                </span>
            <?php endif; ?>

            <?php if ((int) $paged < (int) $max_pg): ?>
                <a href="<?php echo esc_url($hub_permalink); ?>page/<?php echo (int) ($paged + 1); ?>/?q=<?php echo urlencode($search_q); ?>"
                   class="page-link" style="padding:0 16px;width:auto;">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px;font-size:0.8rem;"></i>
                </a>
            <?php else: ?>
                <span class="page-link disabled" style="padding:0 16px;width:auto;opacity:0.4;cursor:default;">
                    Next <i class="fas fa-chevron-right" style="margin-left:6px;font-size:0.8rem;"></i>
                </span>
            <?php endif; ?>

        </div>
    </div>
    <?php endif; ?>

</main>
<?php get_footer(); ?>
