<?php
/**
 * Component: CTA Banner
 * Usage: get_template_part('component/cta-banner/cta-banner', null, $args);
 */

$heading = $args['heading'] ?? 'Ready to get more done in less time?';
$desc = $args['desc'] ?? 'Discover simple, fast, and free tools to help you complete tasks, solve problems, and move forward without friction.';
$btn1_text = $args['btn1_text'] ?? 'Start Using Tools';
$btn1_link = $args['btn1_link'] ?? 'https://dashboard.growreach.app/start';
$btn2_text = $args['btn2_text'] ?? 'Browse All Tools';
$btn2_link = $args['btn2_link'] ?? '/free-tools';
?>

<section class="cta-banner-section">
   <div class="container">
      <div class="cta-banner">
         <div class="cta-logo">GR</div>
         <h2><?php echo esc_html($heading); ?></h2>
         <p><?php echo esc_html($desc); ?></p>
         <div class="cta-buttons">
            <?php if ($btn1_text): ?>
               <a href="<?php echo esc_url($btn1_link); ?>" target="_blank" class="btn btn-white btn-large">
                  <?php echo esc_html($btn1_text); ?>
               </a>
            <?php endif; ?>
            <?php if ($btn2_text): ?>
               <a href="<?php echo esc_url($btn2_link); ?>" target="_blank" class="btn btn-outline-white btn-large">
                  <?php echo esc_html($btn2_text); ?>
               </a>
            <?php endif; ?>
         </div>
      </div>
   </div>
</section>