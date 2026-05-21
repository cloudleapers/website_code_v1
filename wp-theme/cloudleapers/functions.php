<?php
/**
 * CloudLeapers Theme Functions
 */

// ─── Theme Setup ───────────────────────────────────────────────────────────────
function cloudleapers_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption']);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'cloudleapers'),
    ]);
}
add_action('after_setup_theme', 'cloudleapers_setup');

// ─── Enqueue Styles & Scripts ──────────────────────────────────────────────────
function cloudleapers_assets() {
    wp_enqueue_style('cloudleapers-main', get_template_directory_uri() . '/assets/styles.css', [], '1.0.0');
    wp_enqueue_script('cloudleapers-chatbot', get_template_directory_uri() . '/assets/chatbot.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'cloudleapers_assets');

// ─── Custom Nav Walker (for nav__links class) ──────────────────────────────────
class CloudLeapers_Nav_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = implode(' ', $item->classes);
        $active = in_array('current-menu-item', $item->classes) ? ' class="active"' : '';
        $output .= '<li>';
        $output .= '<a href="' . esc_url($item->url) . '"' . $active . '>' . esc_html($item->title) . '</a>';
    }
    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= '</li>';
    }
}

// ─── Template Part: Stats Strip ────────────────────────────────────────────────
function cloudleapers_stats_strip() {
    get_template_part('template-parts/stats-strip');
}

// ─── ACF Options Page (if ACF is active) ───────────────────────────────────────
if (function_exists('acf_add_options_page')) {
    acf_add_options_page([
        'page_title' => 'Site Settings',
        'menu_title' => 'Site Settings',
        'menu_slug'  => 'site-settings',
        'capability' => 'edit_posts',
    ]);
}

// ─── Helper: Get theme field (ACF or fallback) ─────────────────────────────────
function cl_field($field, $fallback = '', $post_id = false) {
    if (function_exists('get_field')) {
        $val = get_field($field, $post_id);
        return $val ? $val : $fallback;
    }
    return $fallback;
}
