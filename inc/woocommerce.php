<?php
/**
 * WooCommerce Support for R&R Theme
 */

// ============================================
// REMOVE DEFAULT STYLES
// ============================================
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

// ============================================
// ADD THEME SUPPORT
// ============================================
add_action('after_setup_theme', 'rr_woocommerce_setup');
function rr_woocommerce_setup() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}

// ============================================
// WRAPPER START/END
// ============================================
remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);

add_action('woocommerce_before_main_content', 'rr_woocommerce_wrapper_start', 10);
function rr_woocommerce_wrapper_start() {
    echo '<section class="section-padding" style="background: var(--rr-cream); padding-top: 120px;"><div class="container">';
}

add_action('woocommerce_after_main_content', 'rr_woocommerce_wrapper_end', 10);
function rr_woocommerce_wrapper_end() {
    echo '</div></section>';
}

// ============================================
// PRODUCT LOOP CUSTOMIZATIONS
// ============================================
remove_action('woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10);
remove_action('woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5);

add_action('woocommerce_before_shop_loop_item_title', 'rr_product_badge', 10);
function rr_product_badge() {
    global $product;
    if ($product->is_on_sale()) {
        echo '<span class="product-badge">Sale</span>';
    }
}

// ============================================
// SINGLE PRODUCT CUSTOMIZATIONS
// ============================================
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40);
remove_action('woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50);

add_action('woocommerce_single_product_summary', 'rr_customization_notice', 6);
function rr_customization_notice() {
    echo '<div style="background: var(--rr-cream); padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 14px;"><i class="fas fa-info-circle" style="color: var(--rr-gold);"></i> All products can be personalized. Add your customization details in the order notes or contact us on WhatsApp.</div>';
}

// ============================================
// CART CUSTOMIZATIONS
// ============================================
add_filter('woocommerce_cart_item_name', 'rr_cart_item_customization', 10, 3);
function rr_cart_item_customization($name, $cart_item, $cart_item_key) {
    if (isset($cart_item['customization'])) {
        $name .= '<div style="font-size: 13px; color: var(--rr-gray); margin-top: 5px;"><i class="fas fa-magic"></i> ' . esc_html($cart_item['customization']) . '</div>';
    }
    return $name;
}

// ============================================
// CHECKOUT CUSTOMIZATIONS
// ============================================
add_action('woocommerce_after_checkout_billing_form', 'rr_customization_checkout_field');
function rr_customization_checkout_field() {
    echo '<div id="rr_customization_field"><h3>' . __('Gift Personalization', 'rr-gifts') . '</h3>';
    woocommerce_form_field('customization_notes', array(
        'type'        => 'textarea',
        'class'       => array('form-row-wide'),
        'label'       => __('Personalization Details', 'rr-gifts'),
        'placeholder' => __('Name to engrave, message, color preferences, etc.', 'rr-gifts'),
        'required'    => false,
    ), '');
    echo '</div>';
}

add_action('woocommerce_checkout_update_order_meta', 'rr_save_customization_field');
function rr_save_customization_field($order_id) {
    if (!empty($_POST['customization_notes'])) {
        update_post_meta($order_id, '_customization_notes', sanitize_textarea_field($_POST['customization_notes']));
    }
}

// ============================================
// ADMIN ORDER DISPLAY
// ============================================
add_action('woocommerce_admin_order_data_after_billing_address', 'rr_display_customization_admin', 10, 1);
function rr_display_customization_admin($order) {
    $customization = get_post_meta($order->get_id(), '_customization_notes', true);
    if ($customization) {
        echo '<p><strong>' . __('Personalization:', 'rr-gifts') . '</strong><br>' . nl2br(esc_html($customization)) . '</p>';
    }
}

// ============================================
// PRODUCT PER PAGE
// ============================================
add_filter('loop_shop_per_page', 'rr_products_per_page', 20);
function rr_products_per_page($cols) {
    return 12;
}

// ============================================
// RELATED PRODUCTS COUNT
// ============================================
add_filter('woocommerce_output_related_products_args', 'rr_related_products_args');
function rr_related_products_args($args) {
    $args['posts_per_page'] = 4;
    $args['columns'] = 4;
    return $args;
}
