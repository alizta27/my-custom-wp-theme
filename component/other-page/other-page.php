<?php
/**
 * Component: Other Page (Explore More Features)
 * Usage: get_template_part('component/other-page/other-page', null, $args);
 */

$heading = $args['heading'] ?? 'Explore More Powerful Features';
$subheading = $args['subheading'] ?? 'Discover more features designed to streamline your workflow.';
$features = $args['features'] ?? [];
$see_all_link = $args['see_all_link'] ?? home_url('/features');
$see_all_text = $args['see_all_text'] ?? 'See All Features';
?>

<?php if (!empty($features)): ?>
    <section class="explore-features section-bg">
        <div class="container">
            <div class="section-header">
                <h2><?php echo esc_html($heading); ?></h2>
                <p><?php echo esc_html($subheading); ?></p>
            </div>

            <div class="explore-grid">
                <?php
                $desc_field = $args['desc_field'] ?? 'feat_hero_desc';
                $limited_features = array_slice($features, 0, 3);
                foreach ($limited_features as $feature_post):
                    $feature_id = $feature_post->ID;
                    $feature_desc = get_field($desc_field, $feature_id);
                    
                    // Fallback to excerpt if custom field is empty
                    if (empty($feature_desc)) {
                        $feature_desc = get_the_excerpt($feature_id);
                    }
                    
                    $short_desc = wp_trim_words($feature_desc, 15, '...');
                    ?>
                    <a href="<?php echo esc_url(get_permalink($feature_id)); ?>" class="explore-card">
                        <h3 class="explore-title"><?php echo esc_html(get_the_title($feature_id)); ?></h3>
                        <?php if ($short_desc): ?>
                            <p class="explore-desc"><?php echo esc_html($short_desc); ?></p>
                        <?php endif; ?>
                        <div class="explore-link">Learn more <i class="fas fa-arrow-right"></i></div>
                    </a>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($see_all_link)): ?>
                <div class="explore-actions">
                    <a href="<?php echo esc_url($see_all_link); ?>"
                        class="btn btn-blue"><?php echo esc_html($see_all_text); ?></a>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>