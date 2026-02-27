<?php

add_shortcode('position_growth_section', function($atts, $content = null) {
    return '<div class="_container"><div class="position_growth_section">' . br_clean($content) . '</div></div>';
});

add_shortcode('position_growth_title', function($atts, $content = null) {
    return '<div class="position_growth_title">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_cards', function($atts, $content = null) {
    return '<div class="position_growth_cards">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_card', function($atts, $content = null) {
    return '<div class="position_growth_card">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_card_title', function($atts, $content = null) {
    return '<div class="position_growth_card_title">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_card_description', function($atts, $content = null) {
    return '<div class="position_growth_card_description">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_card_percent', function($atts, $content = null) {
    return '<div class="position_growth_card_percent">' . br_clean($content) . '</div>';
});

add_shortcode('position_growth_text', function($atts, $content = null) {
    return '<div class="position_growth_text">' . br_clean($content) . '</div>';
});
