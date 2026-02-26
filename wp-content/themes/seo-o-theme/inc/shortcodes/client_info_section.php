<?php

add_shortcode('client_info_block', function($atts, $content = null) {
    return '<div class="_container"><div class="client_info_block">' . br_clean($content) . '</div></div>';
});

add_shortcode('client_info_section', function($atts, $content = null) {
    return '<div class="client_info_section">' . br_clean($content) . '</div>';
});

add_shortcode('client_info_title', function($atts, $content = null) {
    return '<div class="client_info_title">' . br_clean($content) . '</div>';
});

add_shortcode('client_info_text', function($atts, $content = null) {
    return '<div class="client_info_text">' . br_clean($content) . '</div>';
});
