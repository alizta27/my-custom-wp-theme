<?php
/**
 * Component: Results Stats
 * Usage: get_template_part('component/results-stats/results-stats', null, $args);
 */

$heading = $args['heading'] ?? '';
$subheading = $args['subheading'] ?? '';
$stats = $args['stats'] ?? [];

// If there's no heading AND no stats, don't render at all
if (empty($heading) && empty($stats)) {
    return;
}
?>

<section class="results-stats">
    <div class="container">
        <div class="results-stats-inner">
            <?php if (!empty($heading) || !empty($subheading)): ?>
                <div class="section-header white-text">
                    <?php if (!empty($heading)): ?>
                        <h2><?php echo esc_html($heading); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($subheading)): ?>
                        <p><?php echo esc_html($subheading); ?></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($stats)): ?>
                <div class="stats-grid">
                    <?php foreach ($stats as $stat):
                        $icon = $stat['icon'] ?? '';
                        $title = $stat['title'] ?? '';
                        $desc = $stat['desc'] ?? '';

                        // Only render card if it has title OR desc OR icon
                        if (empty($title) && empty($desc) && empty($icon)) {
                            continue;
                        }
                        ?>
                        <div class="stat-card">
                            <?php if (!empty($icon)): ?>
                                <div class="stat-icon">
                                    <?php echo $icon; ?>
                                </div>
                            <?php endif; ?>
                            <div class="stat-content">
                                <?php if (!empty($title)): ?>
                                    <h3><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($desc)): ?>
                                    <p><?php echo esc_html($desc); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>