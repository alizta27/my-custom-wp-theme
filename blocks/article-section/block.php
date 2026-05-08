<?php

/**
 * Block template: Article Section
 * Renders a section with h2 heading + flexible content items (text, image, table)
 */

$section_heading = get_field('section_heading');
$section_id = get_field('section_id');
$content_items = get_field('content_items');

if (empty($section_heading) && empty($content_items)) {
   return;
}

// Sanitize section id
$section_id_attr = !empty($section_id) ? sanitize_title($section_id) : sanitize_title($section_heading);
?>

<section id="<?php echo esc_attr($section_id_attr); ?>">
   <?php if ($section_heading) : ?>
      <h2><?php echo esc_html($section_heading); ?></h2>
   <?php endif; ?>

   <?php if (!empty($content_items)) : ?>
      <?php foreach ($content_items as $item) : ?>

         <?php if ($item['item_type'] === 'text') : ?>
            <div id="<?php echo esc_attr(sanitize_title($item['text_id'])); ?>">
               <?php if (!empty($item['text_heading'])) : ?>
                  <h3><?php echo esc_html($item['text_heading']); ?></h3>
               <?php endif; ?>
               <div class="text-content"><?php echo wp_kses_post($item['text_content']); ?></div>
            </div>

         <?php elseif ($item['item_type'] === 'image') : ?>
            <div class="article-image">
               <?php if (!empty($item['image'])) : ?>
                  <img src="<?php echo esc_url($item['image']); ?>"
                     alt="<?php echo esc_attr($item['image_alt']); ?>">
               <?php endif; ?>
               <?php if (!empty($item['image_caption'])) : ?>
                  <div class="image-caption"><?php echo esc_html($item['image_caption']); ?></div>
               <?php endif; ?>
            </div>

         <?php elseif ($item['item_type'] === 'table') : ?>
            <?php
            $rows = $item['table_rows'] ?? [];
            $num_cols = !empty($rows) ? max(array_map(fn($r) => count($r['row_items'] ?? []), $rows)) : 0;
            if (!empty($rows) && $num_cols > 0) :
            ?>
            <table class="comparison-table">
               <tbody>
                  <?php foreach ($rows as $row) : ?>
                     <tr>
                        <?php foreach ($row['row_items'] ?? [] as $cell) : ?>
                           <td><?php echo wp_kses_post($cell['item_content'] ?? ''); ?></td>
                        <?php endforeach; ?>
                        <?php
                        $cell_count = count($row['row_items'] ?? []);
                        for ($p = $cell_count; $p < $num_cols; $p++) :
                        ?>
                           <td></td>
                        <?php endfor; ?>
                     </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
            <?php endif; ?>

         <?php endif; ?>

      <?php endforeach; ?>
   <?php endif; ?>
</section>