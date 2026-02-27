<?php

add_shortcode('services_page', function($atts, $content = null) {
    ob_start(); ?>
    <section class="services-page">
        <div class="_container">
            <?php echo br_clean($content); ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
});

add_shortcode('services_page_title', function($atts, $content = null) {
    return '<h1 class="services-page__title">' . esc_html($content) . '</h2>';
});

add_shortcode('services_page_grid', function($atts, $content = null) {
    return '<div class="services-page__grid">' . br_clean($content) . '</div>';
});

add_shortcode('service_card', function($atts, $content = null) {
    return '<article class="service-card">' . br_clean($content) . '</article>';
});

add_shortcode('service_card_title', function($atts, $content = null) {
    return '<h3 class="service-card__title">' . esc_html($content) . '</h3>';
});

add_shortcode('service_card_price', function($atts, $content = null) {
    return '<p class="service-card__price">' . esc_html($content) . '</p>';
});

add_shortcode('service_card_description', function($atts, $content = null) {
    return '<div class="service-card__description">' . wp_kses_post($content) . '</div>';
});

add_shortcode('service_card_buttons', function($atts, $content = null) {
    return '<div class="service-card__buttons">' . br_clean($content) . '</div>';
});

add_shortcode('service_button_row', function($atts, $content = null) {
    return '<div class="service-button-row">' . br_clean($content) . '</div>';
});

add_shortcode('service_button', function($atts, $content = null) {
    $href = isset($atts['href']) ? esc_url($atts['href']) : '#';
    return '<a href="' . $href . '" class="service-button">' . esc_html($content) . '</a>';
});
