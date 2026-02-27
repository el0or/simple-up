<?php

add_shortcode('solution_section', function($atts, $content = null) {
    return '<div class="_container"><div class="solution_section">' . br_clean($content) . '</div></div>';
});

add_shortcode('solution_title', function($atts, $content = null) {
    return '<div class="solution_title">' . br_clean($content) . '</div>';
});

add_shortcode('solution_steps', function($atts, $content = null) {
    return '<div class="solution_steps">' . br_clean($content) . '</div>';
});

add_shortcode('solution_step', function($atts, $content = null) {
    return '<div class="solution_step">' . do_shortcode($content) . '</div>';
});

add_shortcode('solution_step_title', function($atts, $content = null) {
    return '<div class="solution_step_title">' . br_clean($content) . '</div>';
});

add_shortcode('solution_step_text', function($atts, $content = null) {
    return '<div class="solution_step_text">' . br_clean($content) . '</div>';
});
