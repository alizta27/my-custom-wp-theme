<?php
/**
 * Guide Section Component
 * 
 * @param array $args
 *   @type array $sections  Array of guide sections, each containing:
 *        @type string $heading  Guide section heading
 *        @type array  $image    Image array (url, alt)
 *        @type array  $content  Array of content blocks (heading, text)
 */

$sections = isset($args['sections']) ? $args['sections'] : [];

if (empty($sections)) {
    return;
}
?>

<div class="guide-section-group">
    <?php foreach ($sections as $section):
        $guide_heading = isset($section['heading']) ? $section['heading'] : '';
        $guide_image = isset($section['image']) ? $section['image'] : [];
        $guide_alt = isset($guide_image['alt']) ? $guide_image['alt'] : '';
        ?>
        <section class="guide">
            <div class="container content-container guide-wrapper">
                <?php if (!empty($guide_heading)): ?>
                    <h2><?php echo esc_html($guide_heading); ?></h2>
                <?php endif; ?>

                <?php if (!empty($guide_image) && !empty($guide_image['url'])): ?>
                    <img src="<?php echo esc_url($guide_image['url']); ?>" alt="<?php echo esc_attr($guide_alt); ?>"
                        class="content-image guide-image">
                <?php endif; ?>

                <?php if (!empty($section['content'])): ?>
                    <div class="guide-wrapper-child">
                        <?php foreach ($section['content'] as $block): ?>
                            <div>
                                <?php if (!empty($block['heading'])): ?>
                                    <h3>
                                        <?php echo esc_html($block['heading']); ?>
                                    </h3>
                                <?php endif; ?>
                                <?php if (!empty($block['text'])): ?>
                                    <div class="guide-text">
                                        <?php echo wp_kses_post($block['text']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>