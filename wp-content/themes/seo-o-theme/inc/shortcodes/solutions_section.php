<?php

add_shortcode('smpl_solutions_container', function($atts, $content = null) {
    return '
        <section class="solutions">
            <div class="_container">
                ' . br_clean($content) . '
            </div>
        </section>
    ';
});

add_shortcode('smpl_solutions_title', function($atts, $content = null) {
    return '<h2 class="solutions__title">' . br_clean($content) . '</h2>';
});

add_shortcode('smpl_solution_grid', function($atts, $content = null) {
    return '<div class="solutions__grid">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_solution_card', function($atts, $content = null) {
    return '
        <div class="solution-card-wrap">
            <div class="solution-card-inner">
                ' . br_clean($content) . '
            </div>
        </div>
    ';
});

add_shortcode('smpl_solution_card_header', function($atts, $content = null) {
    return '<div class="solution-card-header">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_solution_card_body', function($atts, $content = null) {
    return '<div class="solution-card-content">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_solution_title', function($atts, $content = null) {
    return '<h3 class="solution-card__title">' . br_clean($content) . '</h3>';
});

add_shortcode('smpl_solution_button', function() {
    return '<button class="card-plus" aria-hidden="true"></button>';
});

add_shortcode('smpl_solution_subtitle', function($atts, $content = null) {
    return '<p class="solution-card__subtitle">' . br_clean($content) . '</p>';
});