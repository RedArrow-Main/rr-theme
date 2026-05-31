<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

<section class="page-hero" style="min-height: 40vh;">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <?php if (has_excerpt()) : ?>
        <p><?php echo get_the_excerpt(); ?></p>
        <?php endif; ?>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-white);">
    <div class="container" style="max-width: 900px;">
        <div style="font-size: 1.1rem; line-height: 1.9; color: var(--rr-gray);">
            <?php the_content(); ?>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
