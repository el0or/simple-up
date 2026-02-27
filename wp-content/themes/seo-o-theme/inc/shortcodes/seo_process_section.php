<?php

add_shortcode('seo_process_section', function($atts, $content = null) {
    return '<div class="_container"><div class="seo_process_section">' . br_clean($content) . '</div></div>';
});

add_shortcode('seo_process_title', function($atts, $content = null) {
    return '<div class="seo_process_title">' . br_clean($content) . '</div>';
});

add_shortcode('seo_process_content', function($atts, $content = null) {
    return '<div class="seo_process_content">' . br_clean($content) . '</div>';
});

add_shortcode('seo_process_image', function($atts, $content = null) {
    $image_url = get_template_directory_uri() . '/assets/img/seo_kompleks.png';
    return '<img src="' . esc_url($image_url) . '" alt="SEO процесс" class="seo_process_image">';
});

add_shortcode('seo_process_steps', function($atts, $content = null) {
    return '<div class="seo_process_steps">' . br_clean($content) . '</div>';
});

add_shortcode('seo_process_step', function($atts, $content = null) {
    return '<div class="seo_process_step">' . do_shortcode($content) . '</div>';
});

add_shortcode('seo_process_step_number_title', function($atts, $content = null) {
    $content = trim($content);
    // Автоматически выделяем номер (цифра с точкой) в начале текста
    if (preg_match('/^(\d+\.)\s*(.+)$/', $content, $matches)) {
        $number = $matches[1];
        $title = $matches[2];
        $content = '<span class="seo_process_step_number">' . esc_html($number) . '</span><span class="seo_process_step_title">' . esc_html($title) . '</span>';
    }
    return '<div class="seo_process_step_number_title">' . $content . '</div>';
});
