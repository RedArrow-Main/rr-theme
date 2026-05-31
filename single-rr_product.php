<?php get_header(); ?>

<?php while (have_posts()) : the_post(); 
    $price_data = rr_get_product_price(get_the_ID());
    $rating = get_post_meta(get_the_ID(), '_rr_rating', true) ?: '4.5';
    $stock = get_post_meta(get_the_ID(), '_rr_stock', true) ?: '10';
    $customizable = get_post_meta(get_the_ID(), '_rr_customizable', true);
?>

<section class="product-single">
    <div class="product-gallery">
        <div class="main-image">
            <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
            <?php else : ?>
                <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=800" alt="<?php the_title_attribute(); ?>">
            <?php endif; ?>
        </div>
    </div>

    <div class="product-details">
        <h1><?php the_title(); ?></h1>

        <div class="product-rating" style="margin-bottom: 15px;">
            <?php echo rr_display_rating($rating); ?>
            <span style="color: var(--rr-gray); font-size: 14px; margin-left: 10px;">(<?php echo $rating; ?>/5 - 128 reviews)</span>
        </div>

        <div class="price">
            <?php if ($price_data['sale']) : ?>
                <span style="text-decoration: line-through; color: var(--rr-gray); font-size: 1.2rem; margin-right: 15px;">Rs. <?php echo number_format($price_data['regular']); ?></span>
                Rs. <?php echo number_format($price_data['sale']); ?>
            <?php else : ?>
                Rs. <?php echo number_format($price_data['regular']); ?>
            <?php endif; ?>
        </div>

        <div class="description">
            <?php the_content(); ?>
        </div>

        <?php if ($stock <= 5) : ?>
        <div class="urgency-bar">
            <span><i class="fas fa-fire"></i> Only <?php echo $stock; ?> left in stock!</span>
            <span><i class="fas fa-clock"></i> Order in next 2 hours for same-day dispatch</span>
        </div>
        <?php endif; ?>

        <?php if ($customizable) : ?>
        <div class="customization-box">
            <h3><i class="fas fa-magic"></i> Personalize Your Gift</h3>

            <div class="form-group">
                <label>Name to Engrave / Print</label>
                <input type="text" id="custom-name" placeholder="e.g., Ahmed & Fatima" maxlength="30">
            </div>

            <div class="form-group">
                <label>Personal Message (Optional)</label>
                <textarea id="custom-message" rows="3" placeholder="Write a heartfelt message..." maxlength="100"></textarea>
            </div>

            <div class="form-group">
                <label>Choose Color</label>
                <div class="color-picker">
                    <div class="color-option active" style="background: #d4af37;" data-color="gold" title="Gold"></div>
                    <div class="color-option" style="background: #1a1a1a;" data-color="black" title="Black"></div>
                    <div class="color-option" style="background: #8B0000;" data-color="maroon" title="Maroon"></div>
                    <div class="color-option" style="background: #2E5C4F;" data-color="green" title="Forest Green"></div>
                    <div class="color-option" style="background: #4A6741;" data-color="olive" title="Olive"></div>
                </div>
            </div>

            <div class="form-group">
                <label>Font Style</label>
                <select id="font-style">
                    <option value="elegant">Elegant Script</option>
                    <option value="modern">Modern Sans</option>
                    <option value="classic">Classic Serif</option>
                    <option value="playful">Playful Handwritten</option>
                </select>
            </div>

            <div style="background: var(--rr-white); border-radius: 12px; padding: 20px; text-align: center; margin-top: 20px;">
                <p style="font-size: 13px; color: var(--rr-gray); margin-bottom: 10px;"><i class="fas fa-eye"></i> Live Preview</p>
                <div id="live-preview" style="min-height: 100px; display: flex; align-items: center; justify-content: center; background: var(--rr-cream); border-radius: 8px; padding: 20px;">
                    <p style="color: var(--rr-gray); font-style: italic;">Your personalization will appear here...</p>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <div style="display: flex; gap: 15px; margin-bottom: 30px;">
            <a href="https://wa.me/923001234567?text=Hi!%20I%20want%20to%20order%20<?php echo urlencode(get_the_title()); ?>" class="btn btn-primary" target="_blank" style="flex: 1; text-align: center;">
                <i class="fab fa-whatsapp"></i> Order on WhatsApp
            </a>
            <?php if (class_exists('WooCommerce')) : ?>
            <a href="?add-to-cart=<?php echo get_the_ID(); ?>" class="btn btn-outline" style="flex: 1; text-align: center;">
                <i class="fas fa-shopping-bag"></i> Add to Cart
            </a>
            <?php endif; ?>
        </div>

        <div class="bundle-section">
            <h3><i class="fas fa-box-open"></i> Complete the Look</h3>
            <div class="bundle-grid">
                <div class="bundle-item">
                    <img src="https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=300" alt="Gift Wrap">
                    <h4>Premium Gift Wrap</h4>
                    <span>Rs. 299</span>
                </div>
                <div class="bundle-item">
                    <img src="https://images.unsplash.com/photo-1512909006721-3d6018887383?w=300" alt="Greeting Card">
                    <h4>Custom Greeting Card</h4>
                    <span>Rs. 199</span>
                </div>
                <div class="bundle-item">
                    <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=300" alt="Gift Box">
                    <h4>Luxury Gift Box</h4>
                    <span>Rs. 499</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container">
        <div class="section-title">
            <h2>You May Also Like</h2>
        </div>
        <div class="products-grid">
            <?php
            $related = new WP_Query(array(
                'post_type' => 'rr_product',
                'posts_per_page' => 4,
                'post__not_in' => array(get_the_ID()),
                'orderby' => 'rand',
            ));
            while ($related->have_posts()) : $related->the_post();
                $rel_price = get_post_meta(get_the_ID(), '_rr_price', true);
            ?>
            <div class="product-card">
                <div class="product-image">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('rr-product'); ?>
                    <?php else : ?>
                        <img src="https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600" alt="<?php the_title_attribute(); ?>">
                    <?php endif; ?>
                </div>
                <div class="product-info">
                    <h3><?php the_title(); ?></h3>
                    <div class="product-price">Rs. <?php echo number_format($rel_price); ?></div>
                    <a href="<?php the_permalink(); ?>" class="btn btn-outline" style="width: 100%; text-align: center;">View Details</a>
                </div>
            </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>

<?php endwhile; ?>

<?php get_footer(); ?>
