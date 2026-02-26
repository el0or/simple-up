<?php

add_shortcode('services_status_block', function($atts, $content = null) {
    return '<div class="_container"><div class="status">' . br_clean($content) . '</div></div>';
});

add_shortcode('smpl_screen_red', function($atts, $content = null) {
    return '<div class="status_block status_block_red">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_yellow', function($atts, $content = null) {
    return '<div class="status_block status_block_yellow">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_green', function($atts, $content = null) {
    return '<div class="status_block status_block_green">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_title', function($atts, $content = null) {
    return '<div class="title"><p>' . br_clean($content) . '</p></div>';
});

add_shortcode('services_status_item_content', function($atts, $content = null) {
    return '<div class="content">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_description', function($atts, $content = null) {
    return '<div class="description">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_final', function($atts, $content = null) {
    return '<div class="final_description">' . br_clean($content) . '</div>';
});