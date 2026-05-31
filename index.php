<?php get_header(); ?>

<section class="hero-section">
    <div class="hero-content">
        <span class="hero-badge"><i class="fas fa-crown"></i> Premium Personalized Gifts</span>
        <h1>For Every Occasion.<br>For Every <span>Heart.</span></h1>
        <p>We don't just deliver gifts — we deliver feelings. Customized with love, delivered with care, across Pakistan and worldwide.</p>
        <div class="hero-buttons">
            <a href="<?php echo home_url('/shop'); ?>" class="btn btn-primary">Shop Now</a>
            <a href="<?php echo home_url('/customize'); ?>" class="btn btn-secondary">Customize Your Gift</a>
        </div>
    </div>
    <div class="hero-features">
        <span><i class="fas fa-truck"></i> Worldwide Delivery</span>
        <span><i class="fas fa-shield-alt"></i> Secure Payment</span>
        <span><i class="fas fa-undo"></i> Easy Returns</span>
    </div>
    <div class="scroll-down">
        <a href="#categories"><i class="fas fa-chevron-down"></i></a>
    </div>
</section>

<section class="tagline-section">
    <div class="container">
        <h2>"We Don't Just Deliver Gifts — We Deliver Feelings."</h2>
        <p>R&R Personalized Gifts was born from a simple belief: every person deserves a gift that feels made just for them. From birthdays to weddings, Eid to Valentine's, we make every occasion special.</p>
    </div>
</section>

<section id="categories" class="categories-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Shop by Occasion</h2>
            <p>Find the perfect personalized gift for every special moment in life.</p>
        </div>
        <div class="categories-grid">
            <?php
            $categories = array(
                array('name' => 'Birthday Gifts', 'slug' => 'birthday', 'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=400'),
                array('name' => 'Anniversary', 'slug' => 'anniversary', 'image' => 'https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?w=400'),
                array('name' => 'Wedding', 'slug' => 'wedding', 'image' => 'https://images.unsplash.com/photo-1519741497674-611481863552?w=400'),
                array('name' => 'Corporate', 'slug' => 'corporate', 'image' => 'https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=400'),
                array('name' => 'Eid Special', 'slug' => 'eid', 'image' => 'https://images.unsplash.com/photo-1512909006721-3d6018887383?w=400'),
                array('name' => "Valentine's", 'slug' => 'valentines', 'image' => 'https://images.unsplash.com/photo-1518199266791-5375a83190b7?w=400'),
            );
            foreach ($categories as $cat) :
            ?>
            <div class="category-card">
                <img src="<?php echo esc_url($cat['image']); ?>" alt="<?php echo esc_attr($cat['name']); ?>">
                <div class="overlay">
                    <h3><?php echo esc_html($cat['name']); ?></h3>
                    <span>Shop Now <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="how-it-works section-padding">
    <div class="container">
        <div class="section-title">
            <h2>How It Works</h2>
            <p>Ordering your personalized gift is as easy as 1-2-3</p>
        </div>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Choose Your Gift</h3>
                <p>Browse our curated collection of premium gift boxes, frames, mugs, and more. Filter by occasion or budget.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Personalize It</h3>
                <p>Add names, messages, photos, or choose colors and fonts. See a live preview before you buy.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>We Deliver</h3>
                <p>Sit back and relax. We handcraft your gift with love and deliver it to your door — anywhere in Pakistan or worldwide.</p>
            </div>
        </div>
    </div>
</section>

<section class="social-proof">
    <div class="container">
        <div class="proof-grid">
            <div class="proof-item">
                <h3 class="counter" data-target="5000">0</h3>
                <p><i class="fas fa-smile"></i> Happy Customers</p>
            </div>
            <div class="proof-item">
                <h3 class="counter" data-target="500">0</h3>
                <p><i class="fas fa-star"></i> 5-Star Reviews</p>
            </div>
            <div class="proof-item">
                <h3 class="counter" data-target="50">0</h3>
                <p><i class="fas fa-city"></i> Cities Delivered</p>
            </div>
        </div>
    </div>
</section>

<section class="bestsellers-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Bestsellers</h2>
            <p>Our most loved personalized gifts, handpicked by customers like you.</p>
        </div>
        <div class="products-grid">
            <?php
            $bestsellers = array(
                array('name' => 'Custom Name LED Frame', 'price' => '2499', 'sale' => '1999', 'rating' => '4.9', 'image' => 'https://images.unsplash.com/photo-1549465220-1a8b9238cd48?w=600'),
                array('name' => 'Personalized Gift Box', 'price' => '3499', 'sale' => '2999', 'rating' => '4.8', 'image' => 'https://images.unsplash.com/photo-1512909006721-3d6018887383?w=600'),
                array('name' => 'Engraved Wooden Watch', 'price' => '4999', 'sale' => '', 'rating' => '5.0', 'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=600'),
                array('name' => 'Custom Photo Mug', 'price' => '1299', 'sale' => '999', 'rating' => '4.7', 'image' => 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=600'),
                array('name' => 'Name Engraved Necklace', 'price' => '2999', 'sale' => '2499', 'rating' => '4.9', 'image' => 'https://images.unsplash.com/photo-1599643478518-17488fbbcd75?w=600'),
                array('name' => 'Premium Leather Wallet', 'price' => '3999', 'sale' => '3499', 'rating' => '4.8', 'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=600'),
            );
            foreach ($bestsellers as $product) :
            ?>
            <div class="product-card">
                <span class="product-badge">Bestseller</span>
                <div class="product-image">
                    <img src="<?php echo esc_url($product['image']); ?>" alt="<?php echo esc_attr($product['name']); ?>">
                </div>
                <div class="product-info">
                    <h3><?php echo esc_html($product['name']); ?></h3>
                    <div class="product-rating">
                        <?php echo rr_display_rating($product['rating']); ?>
                        <span>(<?php echo $product['rating']; ?>)</span>
                    </div>
                    <div class="product-price">
                        Rs. <?php echo number_format($product['price']); ?>
                        <?php if ($product['sale']) : ?>
                        <span>Rs. <?php echo number_format($product['sale']); ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="#" class="btn btn-outline" style="width: 100%; text-align: center;">Customize Now</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="testimonials-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>What Our Customers Say</h2>
            <p>Real stories from real people who made their loved ones feel special.</p>
        </div>
        <div class="testimonials-grid">
            <?php
            $testimonials = array(
                array('name' => 'Ahmed', 'city' => 'Lahore', 'text' => 'This made my wife cry happy tears. The quality was beyond my expectations and the personalization was perfect. R&R truly delivers feelings, not just gifts.', 'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=150'),
                array('name' => 'Fatima', 'city' => 'Karachi', 'text' => 'I ordered a custom gift box for my best friend\'s birthday. The packaging was luxurious, the products were premium, and the delivery was right on time. Highly recommended!', 'image' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=150'),
                array('name' => 'Hassan', 'city' => 'Islamabad', 'text' => 'The engraved watch I ordered for my father was absolutely stunning. The attention to detail is remarkable. This is now my go-to place for all gifting needs.', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=150'),
            );
            foreach ($testimonials as $t) :
            ?>
            <div class="testimonial-card">
                <p><?php echo esc_html($t['text']); ?></p>
                <div class="testimonial-author">
                    <img src="<?php echo esc_url($t['image']); ?>" alt="<?php echo esc_attr($t['name']); ?>">
                    <div>
                        <h4><?php echo esc_html($t['name']); ?></h4>
                        <span><i class="fas fa-map-marker-alt"></i> <?php echo esc_html($t['city']); ?>, Pakistan</span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="instagram-section section-padding">
    <div class="container">
        <div class="section-title">
            <h2>Follow Us @randrgifts</h2>
            <p>See real customer unboxings and get daily gift inspiration.</p>
        </div>
        <div class="instagram-grid">
            <?php for ($i = 1; $i <= 6; $i++) : ?>
            <div class="instagram-item">
                <img src="https://images.unsplash.com/photo-<?php echo array('1512909006721','1549465220','1515934751635','1519741497674','1518199266791','1556761175')[$i-1]; ?>?w=400&h=400&fit=crop" alt="Instagram post">
                <div class="insta-overlay">
                    <i class="fab fa-instagram"></i>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<?php get_footer(); ?>
