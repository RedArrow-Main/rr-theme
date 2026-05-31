<?php get_header(); ?>

<section class="page-hero" style="min-height: 50vh;">
    <div class="container">
        <h1><?php post_type_archive_title(); ?></h1>
        <p>Browse our complete collection of personalized gifts</p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream); padding-top: 120px;">
    <div class="container">
        <div class="products-grid">
            <?php while (have_posts()) : the_post(); 
                $price_data = rr_get_product_price(get_the_ID());
                $rating = get_post_meta(get_the_ID(), '_rr_rating', true) ?: '4.5';
            ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (has_post_thumbnail()) : ?>
                        <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail('rr-product'); ?></a>
                    <?php else : ?>
                        <a href="<?php the_permalink(); ?>">
                            <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600" alt="<?php the_title_attribute(); ?>">
                        </a>
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <div class="product-rating"><?php echo rr_display_rating($rating); ?></div>
                    <div class="product-price">Rs. <?php echo number_format($price_data['regular']); ?></div>
                    <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="width: 100%; text-align: center; margin-top: 10px;">View Details</a>
                </div>
            </div>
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
