<?php
/**
 * Template Name: Legal
 */
get_header(); ?>

<main class="legal-page">
    <section class="section section-bg">
        <div class="container content-container">
            <?php while (have_posts()):
                the_post(); ?>
                <header class="section-header" style="text-align: left; max-width: 100%; margin-bottom: 60px;">
                    <h1 style="font-weight: 800; color: var(--text-dark); letter-spacing: -1.5px;">
                        <?php the_title(); ?>
                    </h1>
                </header>

                <article class="legal-content">
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
        </div>
    </section>
</main>

<style>
    .legal-page {
        min-height: 60vh;
        padding-top: 40px;
    }

    .legal-content {
        color: var(--text-main);
    }

    .legal-content h2 {
        font-weight: 700;
        color: var(--text-dark);
        margin: 40px 0 20px;
        letter-spacing: -0.5px;
    }

    .legal-content h3 {
        font-weight: 700;
        color: var(--text-dark);
        margin: 30px 0 15px;
    }

    .legal-content p {
        margin-bottom: 20px;
    }

    .legal-content ul,
    .legal-content ol {
        margin-bottom: 24px;
        padding-left: 24px;
    }

    .legal-content li {
        margin-bottom: 12px;
    }
</style>

<?php get_footer(); ?>