<?php
if ( ! defined('ABSPATH') ) { exit; }

if ( ! defined('SEO_O_VERSION') ) {
  define('SEO_O_VERSION', wp_get_theme()->get('Version'));
}

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form','gallery','caption','comment-list','comment-form']);
  register_nav_menus([
    'primary'              => __('Primary Menu', 'seo_o'),
    'main_menu'            => __('Main Menu', 'seo_o'),
    'footer_services_menu' => __('Footer Services Menu', 'seo_o'),
    'footer_about_menu'    => __('Footer About Menu', 'seo_o'),
  ]);
});

add_filter('nav_menu_css_class', function ($classes, $item, $args) {
  if (isset($args->add_li_class)) {
    $classes[] = $args->add_li_class;
  }
  return $classes;
}, 10, 3);

add_action('wp_enqueue_scripts', function () {
    $dist_css = get_template_directory() . '/assets/css/main.css';
    $dist_js  = get_template_directory_uri() . '/assets/js/main.js';

    $css_ver = file_exists($dist_css) ? filemtime($dist_css) : SEO_O_VERSION;
    wp_enqueue_style('seo-o-styles', get_template_directory_uri() . '/assets/css/main.css', [], $css_ver);

    wp_enqueue_script('seo-o-main', $dist_js, [], SEO_O_VERSION, true);

    wp_enqueue_style(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
        [],
        '11.0.0'
    );

    wp_enqueue_script(
        'swiper',
        'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
        [],
        '11.0.0',
        true
    );

    wp_enqueue_script(
        'burger-menu',
        get_template_directory_uri() . '/assets/js/burger-menu.js',
        [],
        '1.0.0',
        true
    );

    wp_enqueue_script(
        'banner-slider',
        get_template_directory_uri() . '/assets/js/banner-slider.js',
        ['swiper'],
        '1.0.0',
        true
    );
    
    wp_enqueue_script(
        'expertiza-slider',
        get_template_directory_uri() . '/assets/js/expertiza-slider.js',
        ['swiper'],
        '1.0.0',
        true
    );

    wp_enqueue_script(
        'phone-mask',
        get_template_directory_uri() . '/assets/js/phone-mask.js',
        [],
        '1.0.0',
        true
    );
});

require_once get_template_directory() . '/inc/shortcodes.php';
require_once get_template_directory() . '/inc/breadcrumbs.php';

function topland_register_settings() {
    add_option('topland_city', 'Ростов-на-Дону');
    add_option('topland_street', 'ТЦ РИО (пр. Михаила Нагибина, 17)');
    add_option('topland_phone', '+7 950 853 17 84');
    add_option('topland_email', 'ipsimple.up@gmail.com');
	add_option('topland_tg', '+79508531784');
	add_option('topland_wa', '79508531784');

    register_setting('general', 'topland_city');
    register_setting('general', 'topland_street');
    register_setting('general', 'topland_phone');
    register_setting('general', 'topland_email');
	register_setting('general', 'topland_tg');
	register_setting('general', 'topland_wa');
}

function topland_settings_init() {
    add_settings_section('topland_settings_section', 'Контактные данные', null, 'general');
    add_settings_field('topland_city', 'Город', 'topland_city_callback', 'general', 'topland_settings_section');
    add_settings_field('topland_street', 'Улица и дом', 'topland_street_callback', 'general', 'topland_settings_section');
    add_settings_field('topland_phone', 'Телефон', 'topland_phone_callback', 'general', 'topland_settings_section');
    add_settings_field('topland_email', 'Email', 'topland_email_callback', 'general', 'topland_settings_section');
	add_settings_field('topland_tg', 'Telegram', 'topland_tg_callback', 'general', 'topland_settings_section');
	add_settings_field('topland_wa', 'What’sApp', 'topland_wa_callback', 'general', 'topland_settings_section');
}

function topland_city_callback() {
    echo "<input type='text' name='topland_city' value='" . esc_attr(get_option('topland_city')) . "' class='regular-text' />";
}

function topland_street_callback() {
    echo "<input type='text' name='topland_street' value='" . esc_attr(get_option('topland_street')) . "' class='regular-text' />";
}

function topland_phone_callback() {
    echo "<input type='text' name='topland_phone' value='" . esc_attr(get_option('topland_phone')) . "' class='regular-text' />";
}

function topland_email_callback() {
    echo "<input type='email' name='topland_email' value='" . esc_attr(get_option('topland_email')) . "' class='regular-text' />";
}
function topland_tg_callback() {
    echo "<input type='text' name='topland_tg' value='" . esc_attr(get_option('topland_tg')) . "' class='regular-text' />";
}
function topland_wa_callback() {
    echo "<input type='text' name='topland_wa' value='" . esc_attr(get_option('topland_wa')) . "' class='regular-text' />";
}
add_action('admin_init', 'topland_register_settings');
add_action('admin_init', 'topland_settings_init');



remove_action('wp_head', 'rest_output_link_wp_head');

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');
remove_filter('the_content_feed', 'wp_staticize_emoji');
remove_filter('comment_text_rss', 'wp_staticize_emoji');
remove_filter('wp_mail', 'wp_staticize_emoji_for_email');