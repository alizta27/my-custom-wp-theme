<?php
/**
 * Component: Role Grid
 * Usage: get_template_part('component/role-grid/role-grid', null, $args);
 */

$heading = $args['heading'] ?? '';
$subheading = $args['subheading'] ?? '';
$roles = $args['roles'] ?? [];
$footer_text = $args['footer_text'] ?? '';

if (empty($heading) && empty($roles)) {
    return;
}
?>

<section class="role-grid-section">
    <div class="container">
        <div class="role-grid-inner">
            <div class="section-header white-text">
                <?php if (!empty($heading)): ?>
                    <h2><?php echo esc_html($heading); ?></h2>
                <?php endif; ?>
                <?php if (!empty($subheading)): ?>
                    <p><?php echo esc_html($subheading); ?></p>
                <?php endif; ?>
            </div>

            <?php if (!empty($roles)): ?>
                <div class="roles-display-grid">
                    <?php foreach ($roles as $role): 
                        $role_content = $role['content'] ?? '';
                        if (empty($role_content)) continue;
                    ?>
                        <div class="role-box">
                            <?php echo nl2br(esc_html($role_content)); ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($footer_text)): ?>
                <div class="role-grid-footer">
                    <p><?php echo esc_html($footer_text); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
