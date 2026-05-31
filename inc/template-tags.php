<?php
/**
 * Custom template tags for R&R Theme
 */

// ============================================
// POSTED ON / META
// ============================================
if (!function_exists('rr_posted_on')) :
function rr_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
    if (get_the_time('U') !== get_the_modified_time('U')) {
        $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
    }

    $time_string = sprintf($time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date()),
        esc_attr(get_the_modified_date(DATE_W3C)),
        esc_html(get_the_modified_date())
    );

    printf('<span class="posted-on"><i class="far fa-calendar"></i> %1$s</span>', $time_string);
}
endif;

// ============================================
// POSTED BY
// ============================================
if (!function_exists('rr_posted_by')) :
function rr_posted_by() {
    printf(
        '<span class="byline"><i class="far fa-user"></i> <span class="author vcard"><a class="url fn n" href="%1$s">%2$s</a></span></span>',
        esc_url(get_author_posts_url(get_the_author_meta('ID'))),
        esc_html(get_the_author())
    );
}
endif;

// ============================================
// ENTRY FOOTER (CATEGORIES & TAGS)
// ============================================
if (!function_exists('rr_entry_footer')) :
function rr_entry_footer() {
    if ('post' === get_post_type()) {
        $categories_list = get_the_category_list(esc_html__(', ', 'rr-gifts'));
        if ($categories_list) {
            printf('<span class="cat-links"><i class="far fa-folder"></i> %1$s</span>', $categories_list);
        }

        $tags_list = get_the_tag_list('', esc_html_x(', ', 'list item separator', 'rr-gifts'));
        if ($tags_list) {
            printf('<span class="tags-links"><i class="far fa-tag"></i> %1$s</span>', $tags_list);
        }
    }

    if (!is_single() && !post_password_required() && (comments_open() || get_comments_number())) {
        echo '<span class="comments-link"><i class="far fa-comment"></i> ';
        comments_popup_link(
            sprintf(
                wp_kses(__('Leave a Comment', 'rr-gifts'), array('span' => array('class' => array()))),
                get_the_title()
            )
        );
        echo '</span>';
    }
}
endif;

// ============================================
// POST NAVIGATION
// ============================================
if (!function_exists('rr_post_navigation')) :
function rr_post_navigation() {
    the_post_navigation(array(
        'prev_text' => '<span class="nav-subtitle"><i class="fas fa-chevron-left"></i> ' . __('Previous', 'rr-gifts') . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-subtitle">' . __('Next', 'rr-gifts') . ' <i class="fas fa-chevron-right"></i></span> <span class="nav-title">%title</span>',
    ));
}
endif;

// ============================================
// PAGINATION
// ============================================
if (!function_exists('rr_pagination')) :
function rr_pagination() {
    the_posts_pagination(array(
        'mid_size'  => 2,
        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __('Previous', 'rr-gifts'),
        'next_text' => __('Next', 'rr-gifts') . ' <i class="fas fa-chevron-right"></i>',
    ));
}
endif;

// ============================================
// BREADCRUMB
// ============================================
if (!function_exists('rr_breadcrumb')) :
function rr_breadcrumb() {
    if (is_front_page() || is_home()) return;

    echo '<nav class="breadcrumb" aria-label="breadcrumb">';
    echo '<a href="' . esc_url(home_url('/')) . '">' . __('Home', 'rr-gifts') . '</a>';

    if (is_category() || is_single()) {
        echo ' <span class="sep">/</span> ';
        if (is_single()) {
            the_category(' <span class="sep">/</span> ');
            echo ' <span class="sep">/</span> ';
            echo '<span class="current">' . get_the_title() . '</span>';
        } else {
            echo '<span class="current">' . single_cat_title('', false) . '</span>';
        }
    } elseif (is_page()) {
        echo ' <span class="sep">/</span> ';
        echo '<span class="current">' . get_the_title() . '</span>';
    } elseif (is_search()) {
        echo ' <span class="sep">/</span> ';
        echo '<span class="current">' . __('Search Results', 'rr-gifts') . '</span>';
    } elseif (is_404()) {
        echo ' <span class="sep">/</span> ';
        echo '<span class="current">' . __('404 Not Found', 'rr-gifts') . '</span>';
    }

    echo '</nav>';
}
endif;
