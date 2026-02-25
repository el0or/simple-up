<?php

add_shortcode('smpl_services_block', function($atts, $content = null) {
    return '
        <section class="services">
            <div class="_container">
            '. br_clean($content) .'
            </div>
        </section>
    ';
});

add_shortcode('smpl_services_title', function($atts, $content = null) {
    return '<h2 class="solutions__title">' . do_shortcode($content) . '</h2>';
});

add_shortcode('smpl_services_grid', function($atts, $content = null) {
    return '
        <div class="services__grid">
            '. do_shortcode($content) .'
        </div>
    ';
});

add_shortcode('smpl_service_card', function($atts, $content = null) {

    $atts = shortcode_atts([
        'style' => 'outline'
    ], $atts);

    $style_class = 'service--' . esc_attr($atts['style']);

    return '<article class="service-card ' . $style_class . '">' . do_shortcode($content) . '</article>';
});

add_shortcode('smpl_service_title', function($atts, $content = null) {
    return '<h3 class="service__title">' . do_shortcode($content) . '</h3>';
});

add_shortcode('smpl_service_text', function($atts, $content = null) {
    return '<p class="service__subtitle">' . do_shortcode($content) . '</p>';
});

add_shortcode('smpl_service_plus', function() {
    return '<button class="service__plus" aria-label="Подробнее">+</button>';
});