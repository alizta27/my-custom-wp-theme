<?php
/**
 * Component: Creator Targeting
 * Usage: get_template_part('component/creator-targeting/creator-targeting', null, $args);
 */

$heading = $args['heading'] ?? '';
$subheading = $args['subheading'] ?? '';
$items = $args['items'] ?? [];

if (empty($heading) && empty($items)) {
    return;
}
?>

<section class="creator-targeting-section">
    <div class="container">
        <div class="section-header">
            <?php if (!empty($heading)): ?>
                <h2><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if (!empty($subheading)): ?>
                <p><?php echo esc_html($subheading); ?></p>
            <?php endif; ?>
        </div>

        <?php if (!empty($items)): ?>
            <div class="creator-grid">
                <?php foreach ($items as $index => $item): 
                    $theme = $item['theme'] ?? 'blue';
                    $values = $item['value_list'] ?? [];
                ?>
                    <div class="creator-card theme-<?php echo esc_attr($theme); ?>">
                        <div class="card-header">
                            <h3 class="card-title">
                                <?php echo esc_html($item['title'] ?? ''); ?>
                            </h3>
                        </div>
                        
                        <?php if (!empty($values)): ?>
                            <div class="card-body">
                                <?php foreach ($values as $val): ?>
                                    <div class="detail-item">
                                        <strong><?php echo esc_html($val['label'] ?? ''); ?>:</strong> <?php echo esc_html($val['text'] ?? ''); ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
