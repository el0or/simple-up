<?php

add_shortcode('cases_section', function($atts, $content = null) {
    ob_start(); ?>
    <section class="cases">
        <div class="_container">
            <?php echo br_clean($content); ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
});


add_shortcode('cases_header', function($atts, $content = null) {
    return '<header class="cases-header">' . br_clean($content) . '</header>';
});


add_shortcode('cases_title', function($atts, $content = null) {
    return '<h2 class="solutions__title">' . esc_html($content) . '</h2>';
});

add_shortcode('cases_grid', function($atts, $content = null) {
    return '<main class="cards-grid">' . br_clean($content) . '</main>';
});


/* =========================
   КАРТОЧКА
========================= */

add_shortcode('case_card', function($atts, $content = null) {
    return '<article class="card-cases">' . br_clean($content) . '</article>';
});


add_shortcode('case_card_img_body', function($atts, $content = null) {
    return '<div class="card-cases-img_body">' . br_clean($content) . '</div>';
});


add_shortcode('case_card_image', function($atts, $content = null) {

    $src = trim($content);
    if (!$src) return '';

    return '
        <div class="card-media">
            <img src="' . esc_url($src) . '" class="illustration" alt="">
        </div>';
});

add_shortcode('case_card_body', function($atts, $content = null) {
    return '<div class="card-body">' . br_clean($content) . '</div>';
});


/* =========================
   ЛЕЙБЛЫ
========================= */

add_shortcode('case_labels', function($atts, $content = null) {
    return '<div class="label-row">' . br_clean($content) . '</div>';
});


add_shortcode('case_label', function($atts, $content = null) {
    return '<span class="label">' . esc_html($content) . '</span>';
});


/* =========================
   ЗАГОЛОВКИ
========================= */

add_shortcode('case_pretitle_title', function($atts, $content = null) {
    return '<div class="pre-title__card-title">' . br_clean($content) . '</div>';
});


add_shortcode('case_pretitle', function($atts, $content = null) {
    return '<p class="pre-title">' . esc_html($content) . '</p>';
});


add_shortcode('case_title', function($atts, $content = null) {
    return '<h3 class="card-title">' . esc_html($content) . '</h3>';
});


/* =========================
   КНОПКА
========================= */

add_shortcode('case_button', function($atts, $content = null) {

    $atts = shortcode_atts([
        'href' => '#'
    ], $atts);

    return '
        <div class="card-actions">
            <a href="' . esc_url($atts['href']) . '" class="btn-cases">
                ' . esc_html($content) . '
            </a>
        </div>';
});


/* =========================
   СТАТИСТИКА
========================= */

add_shortcode('case_stats', function($atts, $content = null) {
    return '<div class="card-stats">' . br_clean($content) . '</div>';
});


add_shortcode('case_stat', function($atts, $content = null) {
    return '<div class="stat">' . br_clean($content) . '</div>';
});


add_shortcode('case_stat_icon', function() {
    return '<span class="stat-icon">↑</span>';
});


add_shortcode('case_stat_value', function($atts, $content = null) {
    return '<span class="stat-value">' . esc_html($content) . '</span>';
});


add_shortcode('case_stat_text', function($atts, $content = null) {
    return '<span class="stat-text">' . esc_html($content) . '</span>';
});


/* =========================
   ПАГИНАЦИЯ
========================= */

add_shortcode('cases_pagination', function($atts, $content = null) {
    return '<footer class="pagination">' . br_clean($content) . '</footer>';
});


add_shortcode('cases_page_btn', function($atts, $content = null) {
    return '<button class="page-btn-cases">' . esc_html($content) . '</button>';
});


add_shortcode('cases_page_btn_active', function($atts, $content = null) {
    return '<button class="page-btn-cases btn--active">' . esc_html($content) . '</button>';
});