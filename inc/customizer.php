<?php
/**
 * R&R Theme Customizer
 */

function rr_customize_register($wp_customize) {

    // ============================================
    // BRAND SETTINGS PANEL
    // ============================================
    $wp_customize->add_panel('rr_brand_panel', array(
        'title'       => __('R&R Brand Settings', 'rr-gifts'),
        'description' => __('Customize your brand colors, logo, and contact info', 'rr-gifts'),
        'priority'    => 10,
    ));

    // Colors Section
    $wp_customize->add_section('rr_colors', array(
        'title'    => __('Brand Colors', 'rr-gifts'),
        'panel'    => 'rr_brand_panel',
        'priority' => 10,
    ));

    $wp_customize->add_setting('rr_primary_color', array(
        'default'           => '#d4af37',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'rr_primary_color', array(
        'label'   => __('Primary Gold Color', 'rr-gifts'),
        'section' => 'rr_colors',
    )));

    $wp_customize->add_setting('rr_dark_color', array(
        'default'           => '#0a0a0a',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'rr_dark_color', array(
        'label'   => __('Dark Background Color', 'rr-gifts'),
        'section' => 'rr_colors',
    )));

    // Contact Info Section
    $wp_customize->add_section('rr_contact', array(
        'title'    => __('Contact Information', 'rr-gifts'),
        'panel'    => 'rr_brand_panel',
        'priority' => 20,
    ));

    $wp_customize->add_setting('rr_whatsapp_number', array(
        'default'           => '923001234567',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_whatsapp_number', array(
        'label'   => __('WhatsApp Number (with country code)', 'rr-gifts'),
        'section' => 'rr_contact',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('rr_email', array(
        'default'           => 'hello@randrgifts.com',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_email', array(
        'label'   => __('Business Email', 'rr-gifts'),
        'section' => 'rr_contact',
        'type'    => 'email',
    ));

    $wp_customize->add_setting('rr_address', array(
        'default'           => 'Lahore, Pakistan',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_address', array(
        'label'   => __('Business Address', 'rr-gifts'),
        'section' => 'rr_contact',
        'type'    => 'text',
    ));

    // Social Links Section
    $wp_customize->add_section('rr_social', array(
        'title'    => __('Social Media Links', 'rr-gifts'),
        'panel'    => 'rr_brand_panel',
        'priority' => 30,
    ));

    $social_platforms = array(
        'instagram' => 'Instagram URL',
        'facebook'  => 'Facebook URL',
        'tiktok'    => 'TikTok URL',
        'youtube'   => 'YouTube URL',
    );

    foreach ($social_platforms as $key => $label) {
        $wp_customize->add_setting("rr_social_{$key}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'refresh',
        ));
        $wp_customize->add_control("rr_social_{$key}", array(
            'label'   => __($label, 'rr-gifts'),
            'section' => 'rr_social',
            'type'    => 'url',
        ));
    }

    // ============================================
    // HOMEPAGE SETTINGS PANEL
    // ============================================
    $wp_customize->add_panel('rr_homepage_panel', array(
        'title'       => __('Homepage Settings', 'rr-gifts'),
        'description' => __('Customize homepage sections', 'rr-gifts'),
        'priority'    => 20,
    ));

    // Hero Section
    $wp_customize->add_section('rr_hero', array(
        'title'    => __('Hero Section', 'rr-gifts'),
        'panel'    => 'rr_homepage_panel',
        'priority' => 10,
    ));

    $wp_customize->add_setting('rr_hero_title', array(
        'default'           => 'For Every Occasion. For Every Heart.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_hero_title', array(
        'label'   => __('Hero Title', 'rr-gifts'),
        'section' => 'rr_hero',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('rr_hero_subtitle', array(
        'default'           => "We don't just deliver gifts — we deliver feelings.",
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_hero_subtitle', array(
        'label'   => __('Hero Subtitle', 'rr-gifts'),
        'section' => 'rr_hero',
        'type'    => 'textarea',
    ));

    $wp_customize->add_setting('rr_hero_bg', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'rr_hero_bg', array(
        'label'   => __('Hero Background Image', 'rr-gifts'),
        'section' => 'rr_hero',
    )));

    // Social Proof Section
    $wp_customize->add_section('rr_social_proof', array(
        'title'    => __('Social Proof Counter', 'rr-gifts'),
        'panel'    => 'rr_homepage_panel',
        'priority' => 20,
    ));

    $wp_customize->add_setting('rr_customers_count', array(
        'default'           => '5000',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_customers_count', array(
        'label'   => __('Happy Customers Count', 'rr-gifts'),
        'section' => 'rr_social_proof',
        'type'    => 'number',
    ));

    $wp_customize->add_setting('rr_reviews_count', array(
        'default'           => '500',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_reviews_count', array(
        'label'   => __('5-Star Reviews Count', 'rr-gifts'),
        'section' => 'rr_social_proof',
        'type'    => 'number',
    ));

    $wp_customize->add_setting('rr_cities_count', array(
        'default'           => '50',
        'sanitize_callback' => 'absint',
        'transport'         => 'refresh',
    ));
    $wp_customize->add_control('rr_cities_count', array(
        'label'   => __('Cities Delivered Count', 'rr-gifts'),
        'section' => 'rr_social_proof',
        'type'    => 'number',
    ));
}
add_action('customize_register', 'rr_customize_register');

// ============================================
// CUSTOM CSS OUTPUT
// ============================================
function rr_customizer_css() {
    $primary = get_theme_mod('rr_primary_color', '#d4af37');
    $dark = get_theme_mod('rr_dark_color', '#0a0a0a');
    ?>
    <style type="text/css">
        :root {
            --rr-gold: <?php echo esc_attr($primary); ?>;
            --rr-black: <?php echo esc_attr($dark); ?>;
        }
    </style>
    <?php
}
add_action('wp_head', 'rr_customizer_css');
