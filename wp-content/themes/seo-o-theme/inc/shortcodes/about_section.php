<?php

// Главный контейнер About
function smpl_about_block_shortcode($atts, $content = null) {
    return '<section class="about"><div class="_container">' . br_clean($content) . '</div></section>';
}
add_shortcode('smpl_about_block', 'smpl_about_block_shortcode');

// Заголовок About
function smpl_about_title_shortcode($atts, $content = null) {
    return '<h2 class="about__title">' . br_clean($content) . '</h2>';
}
add_shortcode('smpl_about_title', 'smpl_about_title_shortcode');

// Сетка About
function smpl_about_grid_shortcode($atts, $content = null) {
    return '<div class="grid-container">' . br_clean($content) . '</div>';
}
add_shortcode('smpl_about_grid', 'smpl_about_grid_shortcode');

// Один элемент сетки (без классов)
function smpl_about_item_shortcode($atts, $content = null) {
    $atts = shortcode_atts([
        'alt' => 'Команда',
        'pos' => '' // item1, item2, item3, item4, item5
    ], $atts);

    // pos превращается в CSS-класс item1/item2/...
    $class = $atts['pos'] ? ' ' . esc_attr($atts['pos']) : '';

    return '
        <div class="grid-item' . $class . '">
            <img src="' . esc_url($content) . '" alt="' . esc_attr($atts['alt']) . '"/>
        </div>
    ';
}
add_shortcode('smpl_about_item', 'smpl_about_item_shortcode');
