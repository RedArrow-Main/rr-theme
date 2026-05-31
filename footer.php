</main><!-- #main-content -->

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3>R&R Personalized Gifts</h3>
                <p>We don't just deliver gifts — we deliver feelings. Creating meaningful, customized gifts for everyone across Pakistan and worldwide.</p>
                <div class="footer-social">
                    <a href="https://instagram.com/randrgifts" target="_blank" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="https://facebook.com/randrgifts" target="_blank" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://tiktok.com/@randrgifts" target="_blank" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    <a href="https://wa.me/923001234567" target="_blank" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>

            <div class="footer-links">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="<?php echo home_url('/'); ?>">Home</a></li>
                    <li><a href="<?php echo home_url('/shop'); ?>">Shop</a></li>
                    <li><a href="<?php echo home_url('/about'); ?>">About Us</a></li>
                    <li><a href="<?php echo home_url('/blog'); ?>">Gift Guide</a></li>
                    <li><a href="<?php echo home_url('/contact'); ?>">Contact</a></li>
                </ul>
            </div>

            <div class="footer-links">
                <h4>Customer Care</h4>
                <ul>
                    <li><a href="<?php echo home_url('/faq'); ?>">FAQ</a></li>
                    <li><a href="<?php echo home_url('/shipping'); ?>">Shipping & Delivery</a></li>
                    <li><a href="<?php echo home_url('/returns'); ?>">Returns Policy</a></li>
                    <li><a href="<?php echo home_url('/privacy'); ?>">Privacy Policy</a></li>
                    <li><a href="<?php echo home_url('/corporate'); ?>">Corporate Gifting</a></li>
                </ul>
            </div>

            <div class="footer-newsletter">
                <h4>Newsletter</h4>
                <p>Subscribe for exclusive offers, new arrivals, and gift inspiration.</p>
                <form class="newsletter-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
                    <input type="email" name="email" placeholder="Your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> R&R Personalized Gifts. All rights reserved. | Made with <i class="fas fa-heart" style="color: var(--rr-gold);"></i> in Pakistan</p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
