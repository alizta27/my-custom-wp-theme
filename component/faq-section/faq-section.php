<?php
/**
 * Component: FAQ Section
 * 
 * Arguments:
 * - heading (string): The title of the FAQ section
 * - items (array): Array of items, each with 'question' and 'answer'
 */

$faq_heading = $args['heading'] ?? '';
$faq_items = $args['items'] ?? [];
?>

<section id="faq" class="faq">
    <div class="container content-container">
        <?php if ($faq_heading): ?>
            <div class="section-header">
                <h2><?php echo esc_html($faq_heading); ?></h2>
            </div>
        <?php endif; ?>

        <div class="accordion">
            <?php foreach ($faq_items as $item): ?>
                <?php 
                $question = $item['question'] ?? '';
                $answer = $item['answer'] ?? '';
                if (!$question || !$answer) continue;
                ?>
                <div class="accordion-item">
                    <button class="accordion-header"><?php echo esc_html($question); ?></button>
                    <div class="accordion-content">
                        <p><?php echo esc_html($answer); ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
