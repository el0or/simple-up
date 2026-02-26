<?php

add_shortcode('client_testimonial_section', function($atts, $content = null) {
    return '<div class="_container"><div class="client_testimonial_section">' . br_clean($content) . '</div></div>';
});

add_shortcode('client_testimonial_header', function($atts, $content = null) {
    return '<div class="client_testimonial_header">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_title', function($atts, $content = null) {
    return '<div class="client_testimonial_title">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_text', function($atts, $content = null) {
    return '<div class="client_testimonial_text">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_footer', function($atts, $content = null) {
    return '<div class="client_testimonial_footer">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_info', function($atts, $content = null) {
    return '<div class="client_testimonial_info">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_name', function($atts, $content = null) {
    return '<div class="client_testimonial_name">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_position', function($atts, $content = null) {
    return '<div class="client_testimonial_position">' . br_clean($content) . '</div>';
});

add_shortcode('client_testimonial_logo_button', function($atts, $content = null) {
    $button_text = !empty($content) ? trim(br_clean($content)) : 'Лого';
    return '<button class="client_testimonial_logo_button">' . esc_html($button_text) . '</button>';
});