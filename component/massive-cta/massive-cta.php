<?php
/**
 * Component: Massive CTA (Value Prop)
 * 
 * Arguments:
 * - eyebrow (string)
 * - heading (string)
 * - desc (string)
 * - btn1_text (string)
 * - btn1_link (string)
 * - btn2_text (string)
 * - btn2_link (string)
 * - social_proof (string)
 */

$eyebrow = $args['eyebrow'] ?? 'STOP DOING THINGS THE HARD WAY';
$heading = $args['heading'] ?? 'Save time on everyday tasks with simple, powerful tools.';
$desc = $args['desc'] ?? 'Explore a growing collection of free tools designed to help you work faster, solve problems, and get more done without unnecessary complexity.';
$btn1_text = $args['btn1_text'] ?? 'Start Using Tools';
$btn1_link = $args['btn1_link'] ?? 'https://dashboard.growreach.app';
$btn2_text = $args['btn2_text'] ?? 'Browse All Tools';
$btn2_link = $args['btn2_link'] ?? '/free-tools';
$social_proof = $args['social_proof'] ?? 'Trusted by thousands of users worldwide';
?>

<section class="massive-cta-section">
    <div class="container">
        <div class="massive-cta-card">
            <?php if ($eyebrow): ?>
                <span class="eyebrow"><?php echo esc_html($eyebrow); ?></span>
            <?php endif; ?>

            <?php if ($heading): ?>
                <h2><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>

            <?php if ($desc): ?>
                <p><?php echo esc_html($desc); ?></p>
            <?php endif; ?>

            <div class="cta-buttons">
                <?php if ($btn1_text): ?>
                    <a href="<?php echo esc_url($btn1_link); ?>" target="_blank"
                        class="btn btn-white btn-large"><?php echo esc_html($btn1_text); ?></a>
                <?php endif; ?>

                <?php if ($btn2_text): ?>
                    <a href="<?php echo esc_url($btn2_link); ?>" target="_blank"
                        class="btn btn-outline-white btn-large"><?php echo esc_html($btn2_text); ?></a>
                <?php endif; ?>
            </div>

            <?php if ($social_proof): ?>
                <p class="social-proof"><?php echo esc_html($social_proof); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>