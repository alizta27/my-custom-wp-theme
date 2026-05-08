<?php
/**
 * Component: Comparison with Price
 * Usage: get_template_part('component/comparison-with-price/comparison-with-price', null, $args);
 */

$heading = $args['heading'] ?? 'More Features, Better Value';
$subheading = $args['subheading'] ?? 'Get comprehensive LinkedIn automation at competitive pricing.';

$card1_title = $args['card1_title'] ?? 'With Other...';
$card1_features = $args['card1_features'] ?? [];
$card1_price = $args['card1_price'] ?? '$15-$45/month';
$card1_price_desc = $args['card1_price_desc'] ?? 'Plus electricity costs & computer wear';

$card2_title = $args['card2_title'] ?? 'With GrowReach...';
$card2_features = $args['card2_features'] ?? [];
$card2_price = $args['card2_price'] ?? '$29/month';
$card2_price_desc = $args['card2_price_desc'] ?? 'Modern cloud-based LinkedIn automation!';
$card2_badge = $args['card2_badge'] ?? 'RECOMMENDED';
?>

<section class="comparison-value section-bg">
    <div class="container">
        <div class="section-header">
            <h2><?php echo esc_html($heading); ?></h2>
            <p><?php echo esc_html($subheading); ?></p>
        </div>

        <div class="features-grid has-2-items">
            <!-- Card 1 (Outline) -->
            <div class="feature-card card-outline">
                <h3><?php echo esc_html($card1_title); ?></h3>
                <ul class="comp-list">
                    <?php if (!empty($card1_features)): ?>
                        <?php foreach ($card1_features as $feature): 
                            $status = $feature['status'] ?? 'pos';
                            $icon = $feature['icon'] ?? '';
                            $text = $feature['text'] ?? '';
                            
                            if (empty($icon)) {
                                if ($status === 'neg') {
                                    $icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
                                } else {
                                    $icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                                }
                            }
                        ?>
                            <li class="comp-list-item">
                                <div class="comp-icon <?php echo esc_attr($status); ?>">
                                    <?php echo $icon; ?>
                                </div>
                                <?php echo esc_html($text); ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
                <div class="price-display">
                    <span class="price-main"><?php echo esc_html($card1_price); ?></span>
                    <p class="price-subtext"><?php echo esc_html($card1_price_desc); ?></p>
                </div>
            </div>

            <!-- Card 2 (Accent) -->
            <div class="feature-card card-accent">
                <?php if ($card2_badge !== false): ?>
                    <span class="card-recommended-badge"><?php echo esc_html($card2_badge); ?></span>
                <?php endif; ?>
                <h3><?php echo esc_html($card2_title); ?></h3>
                <ul class="comp-list">
                    <?php if (!empty($card2_features)): ?>
                        <?php foreach ($card2_features as $feature): 
                            $status = $feature['status'] ?? 'pos';
                            $icon = $feature['icon'] ?? '';
                            $text = $feature['text'] ?? '';
                            
                            if (empty($icon)) {
                                if ($status === 'neg') {
                                    $icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';
                                } else {
                                    $icon = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>';
                                }
                            }
                        ?>
                            <li class="comp-list-item">
                                <div class="comp-icon <?php echo esc_attr($status); ?>">
                                    <?php echo $icon; ?>
                                </div>
                                <?php echo esc_html($text); ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
                <div class="price-display">
                    <span class="price-main"><?php echo esc_html($card2_price); ?></span>
                    <p class="price-subtext"><?php echo esc_html($card2_price_desc); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
