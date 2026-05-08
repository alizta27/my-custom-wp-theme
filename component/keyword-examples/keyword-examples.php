<?php
/**
 * Component: Keyword Examples
 * Usage: get_template_part('component/keyword-examples/keyword-examples', null, $args);
 */

$heading = $args['heading'] ?? '';
$subheading = $args['subheading'] ?? '';
$examples = $args['examples'] ?? [];

if (empty($heading) && empty($examples)) {
    return;
}
?>

<section class="keyword-examples section-bg">
    <div class="container">
        <?php if (!empty($heading) || !empty($subheading)): ?>
            <div class="section-header">
                <?php if (!empty($heading)): ?>
                    <h2><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if (!empty($subheading)): ?>
                    <p><?php echo esc_html($subheading); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($examples)): ?>
            <div class="examples-grid">
                <?php foreach ($examples as $example): 
                    $title = $example['title'] ?? '';
                    $keywords = $example['keywords'] ?? '';
                    $roles = $example['roles'] ?? '';
                    $result = $example['result'] ?? '';
                    $theme = $example['theme'] ?? 'blue';

                    if (empty($title) && empty($result)) continue;
                ?>
                    <div class="example-card theme-<?php echo esc_attr($theme); ?>">
                        <div class="example-content">
                            <h3><?php echo esc_html($title); ?></h3>
                            
                            <?php if (!empty($keywords)): ?>
                                <div class="example-row">
                                    <label>Keyword:</label>
                                    <div class="tags-wrapper">
                                        <?php 
                                        $kw_tags = explode(',', $keywords);
                                        foreach ($kw_tags as $tag): 
                                            $tag = trim($tag);
                                            if (empty($tag)) continue;
                                        ?>
                                            <span class="tag-keyword"><?php echo esc_html($tag); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($roles)): ?>
                                <div class="example-row">
                                    <label>Target Roles:</label>
                                    <div class="tags-wrapper">
                                        <?php 
                                        $role_tags = explode(',', $roles);
                                        foreach ($role_tags as $tag): 
                                            $tag = trim($tag);
                                            if (empty($tag)) continue;
                                        ?>
                                            <span class="tag-role"><?php echo esc_html($tag); ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($result)): ?>
                                <div class="example-result">
                                    <strong>Result:</strong> <?php echo esc_html($result); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
