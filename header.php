<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="R&R Personalized Gifts - For Everyone. Every Occasion. Every Budget. Custom gifts delivered across Pakistan and worldwide.">
    <meta name="keywords" content="personalized gifts Pakistan, custom gift boxes Lahore, birthday gifts online Pakistan, name engraved gifts">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- WhatsApp Floating Button -->
<a href="https://wa.me/923001234567?text=Hello!%20I%20want%20to%20order%20a%20personalized%20gift." class="whatsapp-float" target="_blank" aria-label="Chat on WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>

<header class="site-header">
    <div class="container header-inner">
        <div class="site-logo">
            <a href="<?php echo esc_url(home_url('/')); ?>">
                R&R
                <span>Personalized Gifts</span>
            </a>
        </div>

        <nav class="main-nav">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'nav-menu',
                'container'      => false,
                'fallback_cb'    => false,
            ));
            ?>
        </nav>

        <div class="header-actions">
            <a href="https://wa.me/923001234567?text=Hello!%20I%20want%20to%20order%20a%20personalized%20gift." class="whatsapp-btn" target="_blank">
                <i class="fab fa-whatsapp"></i> Order Now
            </a>

            <?php if (class_exists('WooCommerce')) : ?>
            <a href="<?php echo wc_get_cart_url(); ?>" class="cart-icon">
                <i class="fas fa-shopping-bag"></i>
                <?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
                <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <div class="mobile-menu-toggle" aria-label="Toggle Menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</header>

<main id="main-content">
