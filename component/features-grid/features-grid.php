<?php
/**
 * Features Grid Component
 * 
 * @param array $args
 *   @type string $heading       The section heading
 *   @type string $description   The section description
 *   @type array  $cards         Array of feature cards, each containing:
 *        @type string $icon  Icon text or class
 *        @type string $title Card title
 *        @type string $desc  Card description
 */

$heading = isset($args['heading']) ? $args['heading'] : '';
$description = isset($args['description']) ? $args['description'] : '';
$cards = isset($args['cards']) ? $args['cards'] : [];
$cards_count = is_array($cards) ? count($cards) : 0;

if (empty($cards)) {
    return;
}

$grid_class = 'features-grid';
if ($cards_count === 2) {
    $grid_class .= ' has-2-items';
} elseif ($cards_count === 3) {
    $grid_class .= ' has-3-items';
} elseif ($cards_count === 4) {
    $grid_class .= ' has-4-items';
} elseif ($cards_count === 5) {
    $grid_class .= ' has-5-items';
} elseif ($cards_count === 6) {
    $grid_class .= ' has-6-items';
}
?>

<section id="features" class="features-grid-section">
    <div class="container">
        <?php if (!empty($heading) || !empty($description)): ?>
            <div class="section-header">
                <?php if (!empty($heading)): ?>
                    <h2><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if (!empty($description)): ?>
                    <p><?php echo esc_html($description); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="<?php echo esc_attr($grid_class); ?>">
            <?php foreach ($cards as $card): ?>
                <div class="feature-card">
                    <div class="feature-icon">
                        <?php echo wp_kses_post($card['icon']); /* Allow basic HTML in case it's SVG or FontAwesome */ ?>
                    </div>
                    <h3><?php echo esc_html($card['title']); ?></h3>
                    <p><?php echo esc_html($card['desc']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
