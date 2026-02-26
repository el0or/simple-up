<?php

add_shortcode('results_section', function($atts, $content = null) {
    return '<div class="_container"><div class="results_section">' . br_clean($content) . '</div></div>';
});

add_shortcode('results_title', function($atts, $content = null) {
    return '<div class="results_title">' . br_clean($content) . '</div>';
});

add_shortcode('results_text', function($atts, $content = null) {
    return '<div class="results_text">' . br_clean($content) . '</div>';
});

add_shortcode('results_conversion', function($atts, $content = null) {
    return '<div class="results_conversion">' . br_clean($content) . '</div>';
});

add_shortcode('results_conversion_title', function($atts, $content = null) {
    return '<div class="results_conversion_title">' . br_clean($content) . '</div>';
});

add_shortcode('results_conversion_list', function($atts, $content = null) {
    return '<ul class="results_conversion_list">' . br_clean($content) . '</ul>';
});

add_shortcode('results_conversion_item', function($atts, $content = null) {
    return '<li class="results_conversion_item">' . br_clean($content) . '</li>';
});

add_shortcode('results_conversion_percent', function($atts, $content = null) {
    return '<span class="results_conversion_percent">' . br_clean($content) . '</span>';
});

add_shortcode('results_cards', function($atts, $content = null) {
    return '<div class="results_cards">' . br_clean($content) . '</div>';
});

add_shortcode('results_card', function($atts, $content = null) {
    return '<div class="results_card">' . br_clean($content) . '</div>';
});

add_shortcode('results_card_percent', function($atts, $content = null) {
    return '<div class="results_card_percent">' . br_clean($content) . '</div>';
});

add_shortcode('results_card_text', function($atts, $content = null) {
    return '<div class="results_card_text">' . br_clean($content) . '</div>';
});
