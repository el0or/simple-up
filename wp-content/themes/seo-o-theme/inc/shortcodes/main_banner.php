<?php

add_shortcode('smpl_cases_section', function($atts, $content = null) {
    return '<section class="cases_section_wrapper">
        ' . do_shortcode($content) . '
    </section>';
});


add_shortcode('smpl_cases_banner', function($atts, $content = null) {
    return '<div class="case_page_background"></div>
    <div class="_container">
        <div class="case_page_block">
            ' . br_clean($content) . '
        </div>
    </div>';
});


add_shortcode('smpl_cases_banner_tag', function($atts, $content = null) {
    $tag_text = !empty($content) ? trim($content) : 'SEO кейсы';
    $stars_icon = get_template_directory_uri() . '/assets/img/seo_stars.svg';
    return '<div class="seo_tag">
        <div class="seo_tag_text">' . esc_html($tag_text) . '</div>
        <img src="' . esc_url($stars_icon) . '" style="width: 24px; height: 19px;" alt="SEO">
    </div>';
});


add_shortcode('smpl_cases_banner_title', function($atts, $content = null) {
    return '<div class="case_page_title">' . do_shortcode($content) . '</div>';
});

add_shortcode('smpl_cases_banner_description', function($atts, $content = null) {
    return '<div class="case_page_description">' . do_shortcode($content) . '</div>';
});


add_shortcode('smpl_cases_banner_button', function($atts, $content = null) {
    $button_text = !empty($content) ? trim($content) : 'смотреть кейсы';
    
    return '<div class="case_button_container">
        <a href="#cases" class="case_button">
            <p>' . esc_html($button_text) . '</p>
        </a>
        <div class="case_button_blur_block">
            <div class="case_button_blur"></div>
        </div>
    </div>';
});

add_shortcode('smpl_cases_cards', function($atts, $content = null) {
    $atts = shortcode_atts([
        'class' => '', 
        'slides_per_view' => '',
    ], $atts);

    // Извлекаем заголовок из контента
    preg_match('/\[smpl_cases_cards_title\](.*?)\[\/smpl_cases_cards_title\](.*)/s', $content, $matches);
    $title = isset($matches[1]) ? trim($matches[1]) : '';
    $cards_content = isset($matches[2]) ? $matches[2] : $content;

    $title_html = !empty($title)
        ? '<div class="title_arrows"><h2 class="_h2 unbounded-500">' . esc_html($title) . '</h2></div>'
        : '';

    $uid = 'cases-swiper-' . wp_unique_id();

    return '
    <div class="smpl-slider-section box_slider_section cases-cards-unified ' . esc_attr($atts['class']) . '">
        <div class="_container">
            ' . $title_html . '

            <div class="swiper cases-cards-swiper" id="' . esc_attr($uid) . '">
                <div class="swiper-wrapper">
                    ' . br_clean($cards_content) . '
                </div>
            </div>

        </div>
    </div>';
});

add_shortcode('smpl_cases_cards_title', function($atts, $content = null) {

    return '';
});

add_shortcode('smpl_case_card', function($atts, $content = null) {
    return '<div class="swiper-slide">
        <div class="card">
            <div class="case_box">' . br_clean($content) . '</div>
        </div>
    </div>';
});

add_shortcode('smpl_box_block_title', function($atts, $content = '') {
    if (!$content) return '';
    return '<div class="box_text_title">' . esc_html($content) . '</div>';
});


add_shortcode('smpl_box_description', function($atts, $content = null) {
    return '<div class="box_text_description">' . esc_html($content) . '</div>';
});

//временная обертка для использования единого шаблона
// Шорткод-обертка страницы с классом
add_shortcode('smpl_page_wrapper', function($atts, $content = null) {
    $atts = shortcode_atts([
        'class' => ''
    ], $atts);
    
    $wrapper_class = esc_attr($atts['class']);
    
    if (empty($wrapper_class)) {
        return do_shortcode($content);
    }
    
    // Обработка специальных случаев с _container
    if ($wrapper_class === 'new_page_container') {
        return '<div class="_container"><div class="new_page_container">' . do_shortcode($content) . '</div></div>';
    }
    
    if ($wrapper_class === 'service_card_grid') {
        return '<div class="_container"><div class="service_card_grid">' . do_shortcode($content) . '</div></div>';
    }
    
    // Обычная обертка
    return '<div class="' . $wrapper_class . '">' . do_shortcode($content) . '</div>';
});