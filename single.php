<?php get_header(); ?>

<?php while (have_posts()) : the_post(); ?>

<section class="page-hero" style="min-height: 40vh;">
    <div class="container">
        <h1><?php the_title(); ?></h1>
        <p><i class="far fa-calendar"></i> <?php echo get_the_date(); ?> &nbsp;|&nbsp; <i class="far fa-user"></i> <?php the_author(); ?> &nbsp;|&nbsp; <i class="far fa-folder"></i> <?php the_category(', '); ?></p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-white);">
    <div class="container" style="max-width: 900px;">
        <?php if (has_post_thumbnail()) : ?>
        <div style="border-radius: 20px; overflow: hidden; margin-bottom: 40px;">
            <?php the_post_thumbnail('large', array('style' => 'width: 100%; height: 400px; object-fit: cover;')); ?>
        </div>
        <?php endif; ?>

        <div style="font-size: 1.1rem; line-height: 1.9; color: var(--rr-gray);">
            <?php the_content(); ?>
        </div>

        <div style="margin-top: 50px; padding-top: 30px; border-top: 2px solid var(--rr-border);">
            <h3 style="margin-bottom: 20px;">Share This Article</h3>
            <div class="footer-social">
                <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://wa.me/?text=<?php echo urlencode(get_the_title() . ' - ' . get_permalink()); ?>" target="_blank"><i class="fab fa-whatsapp"></i></a>
                <a href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode(get_permalink()); ?>" target="_blank"><i class="fab fa-pinterest-p"></i></a>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container">
        <div class="section-title">
            <h2>Related Articles</h2>
        </div>
        <div class="blog-grid">
            <?php
            $related_posts = new WP_Query(array(
                'post_type' => 'post',
                'posts_per_page' => 3,
                'post__not_in' => array(get_the_ID()),
                'category__in' => wp_get_post_categories(get_the_ID()),
                'orderby' => 'rand',
            ));
            while ($related_posts->have_posts()) : $related_posts->the_post();
            ?>
            <article class="blog-card">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('rr-blog'); ?></a>
                <?php endif; ?>
                <div class="blog-content">
                    <div class="blog-meta">
                        <span><i class="far fa-calendar"></i> <?php echo get_the_date(); ?></span>
                    </div>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <a href="<?php the_permalink(); ?>" class="read-more">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
