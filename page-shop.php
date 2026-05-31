<?php
/*
Template Name: Shop
*/
get_header();
?>

<section class="page-hero" style="min-height: 50vh;">
    <div class="container">
        <h1>Our Collection</h1>
        <p>Premium personalized gifts for every occasion and budget</p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream); padding-top: 120px;">
    <div class="container">
        <!-- Category Filter -->
        <div style="text-align: center; margin-bottom: 50px;">
            <div style="display: inline-flex; gap: 15px; flex-wrap: wrap; justify-content: center;">
                <a href="<?php echo home_url('/shop'); ?>" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">All</a>
                <a href="?category=birthday" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Birthday</a>
                <a href="?category=anniversary" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Anniversary</a>
                <a href="?category=wedding" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Wedding</a>
                <a href="?category=corporate" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Corporate</a>
                <a href="?category=eid" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Eid</a>
                <a href="?category=valentines" class="btn btn-outline" style="padding: 10px 25px; font-size: 14px;">Valentine's</a>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="products-grid">
            <?php
            $paged = get_query_var('paged') ? get_query_var('paged') : 1;
            $args = array(
                'post_type'      => 'rr_product',
                'posts_per_page' => 12,
                'paged'          => $paged,
                'orderby'        => 'date',
                'order'          => 'DESC',
            );

            if (isset($_GET['category'])) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'rr_category',
                        'field'    => 'slug',
                        'terms'    => sanitize_text_field($_GET['category']),
                    ),
                );
            }

            $products = new WP_Query($args);

            if ($products->have_posts()) :
                while ($products->have_posts()) : $products->the_post();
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
                    <div class="product-rating">
                        <?php echo rr_display_rating($rating); ?>
                    </div>
                    <div class="product-price">
                        <?php if ($price_data['sale']) : ?>
                            <span style="text-decoration: line-through; color: var(--rr-gray); font-size: 14px; margin-right: 10px;">Rs. <?php echo number_format($price_data['regular']); ?></span>
                            Rs. <?php echo number_format($price_data['sale']); ?>
                        <?php else : ?>
                            Rs. <?php echo number_format($price_data['regular']); ?>
                        <?php endif; ?>
                    </div>
                    <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="width: 100%; text-align: center; margin-top: 10px;">Customize Now</a>
                </div>
            </div>
            <?php
                endwhile;
            else :
            ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 60px;">
                <i class="fas fa-box-open" style="font-size: 4rem; color: var(--rr-gold); margin-bottom: 20px;"></i>
                <h3>No products found</h3>
                <p style="color: var(--rr-gray);">Check back soon or browse other categories.</p>
            </div>
            <?php endif; wp_reset_postdata(); ?>
        </div>

        <!-- Pagination -->
        <?php if ($products->max_num_pages > 1) : ?>
        <div style="text-align: center; margin-top: 50px;">
            <?php
            echo paginate_links(array(
                'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format'    => '?paged=%#%',
                'current'   => max(1, get_query_var('paged')),
                'total'     => $products->max_num_pages,
                'prev_text' => '<i class="fas fa-chevron-left"></i> Previous',
                'next_text' => 'Next <i class="fas fa-chevron-right"></i>',
            ));
            ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
