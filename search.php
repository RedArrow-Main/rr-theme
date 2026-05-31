<?php get_header(); ?>

<section class="page-hero" style="min-height: 40vh;">
    <div class="container">
        <h1>Search Results</h1>
        <p><?php printf('You searched for: "%s"', get_search_query()); ?></p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container">
        <?php if (have_posts()) : ?>
        <div class="blog-grid">
            <?php while (have_posts()) : the_post(); ?>
            <article class="blog-card">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('rr-blog'); ?></a>
                <?php endif; ?>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></span>
                        <span><i class="far fa-folder"></i> <?php the_category(', '); ?></span>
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

        <?php else : ?>
        <div style="text-align: center; max-width: 600px; margin: 0 auto;">
            <i class="fas fa-search" style="font-size: 4rem; color: var(--rr-gold); margin-bottom: 20px;"></i>
            <h2 style="margin-bottom: 15px;">No Results Found</h2>
            <p style="color: var(--rr-gray); margin-bottom: 30px;">We couldn't find anything matching your search. Try different keywords or browse our categories.</p>
            <a href="<?php echo home_url('/'); ?>" class="btn btn-primary">Back to Home</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
