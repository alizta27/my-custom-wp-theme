<?php
/**
 * Component: Comparison Advantage
 * Usage: get_template_part('component/comparison-advantage/comparison-advantage', null, $args);
 */

$heading = $args['heading'] ?? 'The Engagement Advantage';
$subheading = $args['subheading'] ?? 'GrowReach goes beyond basic outreach - engage with your network through automated comments and post boosting.';

$card1_title = $args['card1_title'] ?? 'With Competitor...';
$card1_features = $args['card1_features'] ?? [];

$card2_title = $args['card2_title'] ?? 'With GrowReach...';
$card2_features = $args['card2_features'] ?? [];

$banner_text = $args['banner_text'] ?? '💰 Get comprehensive LinkedIn engagement with GrowReach\'s all-in-one solution!';
?>

<section class="comparison-advantage section-bg">
    <div class="container">
        <div class="section-header">
            <h2><?php echo esc_html($heading); ?></h2>
            <p><?php echo esc_html($subheading); ?></p>
        </div>

        <div class="features-grid has-2-items">
            <!-- Card 1 -->
            <div class="feature-card card-outline-red">
                <h3><?php echo esc_html($card1_title); ?></h3>
                <ul class="comp-list">
                    <?php if (!empty($card1_features)): ?>
                        <?php foreach ($card1_features as $feature):
                            $status = $feature['status'] ?? 'neg';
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
                    <?php else: ?>
                        <li class="comp-list-item">
                            <div class="comp-icon neg">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </div>
                            Manual engagement required
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Card 2 -->
            <div class="feature-card card-outline">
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
                    <?php else: ?>
                        <li class="comp-list-item">
                            <div class="comp-icon pos">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            AI automated execution
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <?php if (!empty($banner_text)): ?>
            <div class="advantage-banner">
                <?php echo esc_html($banner_text); ?>
            </div>
        <?php endif; ?>
    </div>
</section>