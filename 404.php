<?php get_header(); ?>

<section class="page-hero" style="min-height: 60vh;">
    <div class="container">
        <h1 style="font-size: 6rem; margin-bottom: 20px;">404</h1>
        <p style="font-size: 1.5rem; margin-bottom: 30px;">Oops! This gift seems to be missing.</p>
        <p style="color: rgba(255,255,255,0.7); margin-bottom: 40px;">The page you're looking for doesn't exist or has been moved.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">
            <i class="fas fa-home"></i> Back to Home
        </a>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container" style="text-align: center; max-width: 600px;">
        <h2 style="margin-bottom: 20px;">Looking for Something?</h2>
        <p style="color: var(--rr-gray); margin-bottom: 30px;">Try searching our collection or browse our popular categories.</p>

        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" style="margin-bottom: 40px;">
            <div style="display: flex; gap: 10px; max-width: 500px; margin: 0 auto;">
                <input type="search" name="s" placeholder="Search gifts..." style="flex: 1; padding: 14px 20px; border: 2px solid var(--rr-border); border-radius: 50px; font-family: var(--font-body); font-size: 15px;">
                <button type="submit" class="btn btn-primary" style="padding: 14px 30px;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>

        <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo home_url('/shop'); ?>" class="btn btn-outline">Shop All</a>
            <a href="<?php echo home_url('/about'); ?>" class="btn btn-outline">About Us</a>
            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-outline">Contact</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
