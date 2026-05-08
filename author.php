<?php get_header(); ?>

<?php
$author_id = get_queried_object_id();
$author_name = get_the_author_meta('display_name', $author_id);
$author_bio = get_the_author_meta('description', $author_id);
$author_avatar = get_avatar_url($author_id, ['size' => 96]);
?>

<div class="author-archive-wrap learn-page-wrap">

    <div class="author-profile-header">
        <img src="<?php echo esc_url($author_avatar); ?>" width="96" height="96"
            alt="<?php echo esc_attr($author_name); ?>" class="author-profile-photo">
        <div class="author-profile-info">
            <h1 class="author-profile-name">
                <?php echo esc_html($author_name); ?>
            </h1>
            <div class="author-post-count">
                <i class="fas fa-newspaper"></i> <?php 
                $author_post_count = count_user_posts($author_id);
                echo intval($author_post_count) . ' ' . _n('Article', 'Articles', $author_post_count); 
                ?> Published
            </div>
            <?php if ($author_bio): ?>
            <p class="author-profile-bio">
                <?php echo esc_html($author_bio); ?>
            </p>
            <?php
endif; ?>
            <div class="author-social-links" style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: 16px;">
            <?php 
            $socials = [
                'Website'  => ['url' => get_the_author_meta('user_url', $author_id),  'icon' => 'fas fa-link'],
                'LinkedIn' => ['url' => get_the_author_meta('linkedin', $author_id),  'icon' => 'fab fa-linkedin'],
                'Twitter'  => ['url' => get_the_author_meta('twitter', $author_id),   'icon' => 'fab fa-twitter'],
                'Facebook' => ['url' => get_the_author_meta('facebook', $author_id),  'icon' => 'fab fa-facebook'],
                'Instagram'=> ['url' => get_the_author_meta('instagram', $author_id), 'icon' => 'fab fa-instagram'],
                'YouTube'  => ['url' => get_the_author_meta('youtube', $author_id),   'icon' => 'fab fa-youtube'],
                'GitHub'   => ['url' => get_the_author_meta('github', $author_id),    'icon' => 'fab fa-github'],
            ];
            
            // If Website is a linkedin URL and linkedin field is empty, migrate it
            if (!empty($socials['Website']['url']) && strpos($socials['Website']['url'], 'linkedin.com') !== false && empty($socials['LinkedIn']['url'])) {
                $socials['LinkedIn']['url'] = $socials['Website']['url'];
                $socials['Website']['url'] = '';
            }

            foreach ($socials as $platform => $data):
                if (!empty($data['url'])):
            ?>
                <a href="<?php echo esc_url($data['url']); ?>" target="_blank" rel="noopener"
                    class="author-profile-social"><i class="<?php echo esc_attr($data['icon']); ?>"></i> <?php echo esc_html($platform); ?></a>
            <?php 
                endif;
            endforeach; 
            ?>
            </div>
        </div>
    </div>

    <h2 class="author-posts-heading">Articles by
        <?php echo esc_html($author_name); ?>
    </h2>

    <div class="author-posts-grid">
        <?php while (have_posts()):
    the_post(); ?>
        <article class="author-post-card">
            <div class="author-post-meta">
                <?php
    $cats = get_the_category();
    if ($cats)
        echo '<span class="post-category">' . esc_html($cats[0]->name) . '</span>';
?>
                <span class="post-date">
                    <?php echo get_the_date('M j, Y'); ?>
                </span>
                <span class="post-readtime">
                    <?php echo growreach_reading_time(); ?> min read
                </span>
            </div>
            <h3 class="author-post-title">
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>
            <p class="author-post-excerpt">
                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
            </p>
        </article>
        <?php
endwhile; ?>
    </div>

    <?php the_posts_pagination(); ?>

</div>

<?php get_footer(); ?>