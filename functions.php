<?php
/**
 * R&R Personalized Gifts Theme Functions
 */

if (!defined('ABSPATH')) {
    exit;
}

// Theme Version
define('RR_THEME_VERSION', '1.0.0');

// Include required files
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/template-tags.php';
if (class_exists('WooCommerce')) {
    require_once get_template_directory() . '/inc/woocommerce.php';
}


// ============================================
// THEME SETUP
// ============================================
add_action('after_setup_theme', 'rr_theme_setup');
function rr_theme_setup() {

    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('woocommerce');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Register menus
    register_nav_menus(array(
        'primary'   => __('Primary Menu', 'rr-gifts'),
        'footer'    => __('Footer Menu', 'rr-gifts'),
        'mobile'    => __('Mobile Menu', 'rr-gifts'),
    ));

    // Image sizes
    add_image_size('rr-product', 600, 600, true);
    add_image_size('rr-category', 400, 400, true);
    add_image_size('rr-blog', 800, 500, true);
    add_image_size('rr-testimonial', 150, 150, true);
}

// ============================================
// ENQUEUE SCRIPTS & STYLES
// ============================================
add_action('wp_enqueue_scripts', 'rr_enqueue_scripts');
function rr_enqueue_scripts() {

    // Google Fonts
    wp_enqueue_style('rr-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap', array(), null);

    // Font Awesome
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', array(), '6.4.0');

    // Main stylesheet
    wp_enqueue_style('rr-style', get_stylesheet_uri(), array('rr-fonts', 'font-awesome'), RR_THEME_VERSION);

    // Custom JS
    wp_enqueue_script('rr-main', get_template_directory_uri() . '/js/main.js', array('jquery'), RR_THEME_VERSION, true);

    // Pass AJAX URL to JS
    wp_localize_script('rr-main', 'rr_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('rr_nonce'),
    ));
}

// ============================================
// ADMIN SCRIPTS
// ============================================
add_action('admin_enqueue_scripts', 'rr_admin_scripts');
function rr_admin_scripts($hook) {
    if ($hook === 'post.php' || $hook === 'post-new.php') {
        wp_enqueue_style('rr-admin', get_template_directory_uri() . '/css/admin.css', array(), RR_THEME_VERSION);
    }
}

// ============================================
// CUSTOM POST TYPES
// ============================================
add_action('init', 'rr_register_post_types');
function rr_register_post_types() {

    // Products Custom Post Type
    $product_labels = array(
        'name'                  => __('Products', 'rr-gifts'),
        'singular_name'         => __('Product', 'rr-gifts'),
        'menu_name'             => __('Products', 'rr-gifts'),
        'add_new'               => __('Add New Product', 'rr-gifts'),
        'add_new_item'          => __('Add New Product', 'rr-gifts'),
        'edit_item'             => __('Edit Product', 'rr-gifts'),
        'new_item'              => __('New Product', 'rr-gifts'),
        'view_item'             => __('View Product', 'rr-gifts'),
        'search_items'          => __('Search Products', 'rr-gifts'),
        'not_found'             => __('No products found', 'rr-gifts'),
        'not_found_in_trash'    => __('No products found in trash', 'rr-gifts'),
    );

    register_post_type('rr_product', array(
        'labels'            => $product_labels,
        'public'            => true,
        'has_archive'       => true,
        'rewrite'           => array('slug' => 'products'),
        'supports'          => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'menu_icon'         => 'dashicons-gift',
        'menu_position'     => 5,
        'show_in_rest'      => true,
    ));

    // Testimonials Custom Post Type
    $testimonial_labels = array(
        'name'          => __('Testimonials', 'rr-gifts'),
        'singular_name' => __('Testimonial', 'rr-gifts'),
        'menu_name'     => __('Testimonials', 'rr-gifts'),
    );

    register_post_type('rr_testimonial', array(
        'labels'        => $testimonial_labels,
        'public'        => false,
        'show_ui'       => true,
        'supports'      => array('title', 'editor', 'thumbnail'),
        'menu_icon'     => 'dashicons-format-quote',
        'menu_position' => 6,
    ));

    // FAQ Custom Post Type
    $faq_labels = array(
        'name'          => __('FAQs', 'rr-gifts'),
        'singular_name' => __('FAQ', 'rr-gifts'),
        'menu_name'     => __('FAQs', 'rr-gifts'),
    );

    register_post_type('rr_faq', array(
        'labels'        => $faq_labels,
        'public'        => false,
        'show_ui'       => true,
        'supports'      => array('title', 'editor'),
        'menu_icon'     => 'dashicons-editor-help',
        'menu_position' => 7,
    ));
}

// ============================================
// CUSTOM TAXONOMIES
// ============================================
add_action('init', 'rr_register_taxonomies');
function rr_register_taxonomies() {

    // Product Categories
    register_taxonomy('rr_category', 'rr_product', array(
        'labels'        => array(
            'name'          => __('Categories', 'rr-gifts'),
            'singular_name' => __('Category', 'rr-gifts'),
        ),
        'hierarchical'    => true,
        'public'        => true,
        'rewrite'       => array('slug' => 'gift-category'),
        'show_in_rest'  => true,
    ));

    // Product Occasions
    register_taxonomy('rr_occasion', 'rr_product', array(
        'labels'        => array(
            'name'          => __('Occasions', 'rr-gifts'),
            'singular_name' => __('Occasion', 'rr-gifts'),
        ),
        'hierarchical'    => true,
        'public'        => true,
        'rewrite'       => array('slug' => 'occasion'),
    ));
}

// ============================================
// CUSTOM META BOXES FOR PRODUCTS
// ============================================
add_action('add_meta_boxes', 'rr_add_product_meta_boxes');
function rr_add_product_meta_boxes() {
    add_meta_box(
        'rr_product_details',
        __('Product Details', 'rr-gifts'),
        'rr_product_details_callback',
        'rr_product',
        'normal',
        'high'
    );
}

function rr_product_details_callback($post) {
    wp_nonce_field('rr_product_meta', 'rr_product_meta_nonce');

    $price = get_post_meta($post->ID, '_rr_price', true);
    $sale_price = get_post_meta($post->ID, '_rr_sale_price', true);
    $stock = get_post_meta($post->ID, '_rr_stock', true);
    $rating = get_post_meta($post->ID, '_rr_rating', true);
    $customizable = get_post_meta($post->ID, '_rr_customizable', true);
    ?>
    <p>
        <label><strong><?php _e('Price (PKR):', 'rr-gifts'); ?></strong></label><br>
        <input type="number" name="rr_price" value="<?php echo esc_attr($price); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong><?php _e('Sale Price (PKR):', 'rr-gifts'); ?></strong></label><br>
        <input type="number" name="rr_sale_price" value="<?php echo esc_attr($sale_price); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong><?php _e('Stock Quantity:', 'rr-gifts'); ?></strong></label><br>
        <input type="number" name="rr_stock" value="<?php echo esc_attr($stock); ?>" style="width:100%;">
    </p>
    <p>
        <label><strong><?php _e('Rating (1-5):', 'rr-gifts'); ?></strong></label><br>
        <input type="number" name="rr_rating" value="<?php echo esc_attr($rating); ?>" min="1" max="5" step="0.1" style="width:100%;">
    </p>
    <p>
        <label>
            <input type="checkbox" name="rr_customizable" value="1" <?php checked($customizable, '1'); ?>>
            <strong><?php _e('Allow Customization', 'rr-gifts'); ?></strong>
        </label>
    </p>
    <?php
}

add_action('save_post', 'rr_save_product_meta');
function rr_save_product_meta($post_id) {
    if (!isset($_POST['rr_product_meta_nonce']) || !wp_verify_nonce($_POST['rr_product_meta_nonce'], 'rr_product_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['rr_price'])) update_post_meta($post_id, '_rr_price', sanitize_text_field($_POST['rr_price']));
    if (isset($_POST['rr_sale_price'])) update_post_meta($post_id, '_rr_sale_price', sanitize_text_field($_POST['rr_sale_price']));
    if (isset($_POST['rr_stock'])) update_post_meta($post_id, '_rr_stock', sanitize_text_field($_POST['rr_stock']));
    if (isset($_POST['rr_rating'])) update_post_meta($post_id, '_rr_rating', sanitize_text_field($_POST['rr_rating']));
    update_post_meta($post_id, '_rr_customizable', isset($_POST['rr_customizable']) ? '1' : '0');
}

// ============================================
// WIDGET AREAS
// ============================================
add_action('widgets_init', 'rr_widgets_init');
function rr_widgets_init() {
    register_sidebar(array(
        'name'          => __('Blog Sidebar', 'rr-gifts'),
        'id'            => 'blog-sidebar',
        'description'   => __('Widgets for blog sidebar', 'rr-gifts'),
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget 1', 'rr-gifts'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Widget 2', 'rr-gifts'),
        'id'            => 'footer-2',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ));
}

// ============================================
// CUSTOM SHORTCODES
// ============================================

// WhatsApp Button Shortcode
add_shortcode('rr_whatsapp', 'rr_whatsapp_shortcode');
function rr_whatsapp_shortcode($atts) {
    $atts = shortcode_atts(array(
        'number' => '923001234567',
        'text'   => 'Hello! I want to order a personalized gift.',
        'label'  => 'Chat on WhatsApp',
    ), $atts);

    $url = 'https://wa.me/' . esc_attr($atts['number']) . '?text=' . urlencode($atts['text']);
    return '<a href="' . esc_url($url) . '" class="btn btn-primary whatsapp-btn" target="_blank"><i class="fab fa-whatsapp"></i> ' . esc_html($atts['label']) . '</a>';
}

// Social Proof Counter Shortcode
add_shortcode('rr_counter', 'rr_counter_shortcode');
function rr_counter_shortcode($atts) {
    $atts = shortcode_atts(array(
        'number' => '5000',
        'label'  => 'Happy Customers',
        'icon'   => 'fa-users',
    ), $atts);

    return '<div class="proof-item"><h3 class="counter" data-target="' . esc_attr($atts['number']) . '">0</h3><p><i class="fas ' . esc_attr($atts['icon']) . '"></i> ' . esc_html($atts['label']) . '</p></div>';
}

// ============================================
// AJAX HANDLERS
// ============================================
add_action('wp_ajax_rr_contact_form', 'rr_handle_contact_form');
add_action('wp_ajax_nopriv_rr_contact_form', 'rr_handle_contact_form');
function rr_handle_contact_form() {
    check_ajax_referer('rr_nonce', 'nonce');

    $name = sanitize_text_field($_POST['name']);
    $email = sanitize_email($_POST['email']);
    $phone = sanitize_text_field($_POST['phone']);
    $message = sanitize_textarea_field($_POST['message']);

    $to = get_option('admin_email');
    $subject = 'New Contact Form Submission from ' . $name;
    $body = "Name: $name
Email: $email
Phone: $phone

Message:
$message";
    $headers = array('Content-Type: text/plain; charset=UTF-8', "Reply-To: $email");

    wp_mail($to, $subject, $body, $headers);

    wp_send_json_success(array('message' => __('Thank you! We will contact you soon.', 'rr-gifts')));
}

// ============================================
// CUSTOM FUNCTIONS
// ============================================

// Get product price
function rr_get_product_price($post_id) {
    $price = get_post_meta($post_id, '_rr_price', true);
    $sale_price = get_post_meta($post_id, '_rr_sale_price', true);

    if ($sale_price && $sale_price < $price) {
        return array('regular' => $price, 'sale' => $sale_price);
    }
    return array('regular' => $price, 'sale' => '');
}

// Display star rating
function rr_display_rating($rating) {
    $output = '<div class="product-rating">';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $rating) {
            $output .= '<i class="fas fa-star"></i>';
        } elseif ($i - 0.5 <= $rating) {
            $output .= '<i class="fas fa-star-half-alt"></i>';
        } else {
            $output .= '<i class="far fa-star"></i>';
        }
    }
    $output .= '</div>';
    return $output;
}

// Get products by category
function rr_get_products_by_category($category_slug, $limit = 6) {
    $args = array(
        'post_type'      => 'rr_product',
        'posts_per_page' => $limit,
        'tax_query'      => array(
            array(
                'taxonomy' => 'rr_category',
                'field'    => 'slug',
                'terms'    => $category_slug,
            ),
        ),
    );
    return new WP_Query($args);
}

// ============================================
// WOOCOMMERCE SUPPORT (if active)
// ============================================
add_action('after_setup_theme', 'rr_woocommerce_support');
function rr_woocommerce_support() {
    if (class_exists('WooCommerce')) {
        add_theme_support('woocommerce');
        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }
}

// Remove default WooCommerce styles
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

// ============================================
// EXCERPT LENGTH
// ============================================
add_filter('excerpt_length', 'rr_custom_excerpt_length');
function rr_custom_excerpt_length($length) {
    return 25;
}

add_filter('excerpt_more', 'rr_custom_excerpt_more');
function rr_custom_excerpt_more($more) {
    return '...';
}

// ============================================
// SECURITY HEADERS
// ============================================
add_action('send_headers', 'rr_security_headers');
function rr_security_headers() {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// ============================================
// DISABLE EMOJIS
// ============================================
add_action('init', 'rr_disable_emojis');
function rr_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
}
