<?php get_header(); ?>

<section class="page-hero">
    <div class="container">
        <h1><?php echo is_category() ? single_cat_title('', false) : (is_tag() ? single_tag_title('', false) : 'Gift Guide'); ?></h1>
        <p><?php echo category_description() ?: 'Tips, ideas, and inspiration for the perfect gift.'; ?></p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container">
        <div class="blog-grid">
            <?php while (have_posts()) : the_post(); ?>
            <article class="blog-card">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('rr-blog'); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php the_permalink(); ?>">
                        <img src="https://images.unsplash.com/photo-1512909006721-3d6018887383?w=800" alt="<?php the_title_attribute(); ?>">
                    </a>
                <?php endif; ?>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></span>
                        <span><i class="far fa-user"></i> <?php the_author(); ?></span>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                    <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endwhile; ?>
        </div>

        <div style="text-align: center; margin-top: 50px;">
            <?php the_posts_pagination(array(
                'mid_size' => 2,
                'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
            )); ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
