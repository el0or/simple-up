<?php

add_shortcode('smpl_team_experts_block', function($atts, $content = null) {
    return '
    <section class="team-garanty">
        <section class="team-experts">
            <div class="_container">
                ' . br_clean($content) . '
            </div>
        </section>
    </section>';
});

add_shortcode('smpl_team_experts_title', function($atts, $content = null) {
    return '<h2 class="team-experts__title">' . br_clean($content) . '</h2>';
});

add_shortcode('smpl_team_experts_carousel', function($atts, $content = null) {
    return '
    <div class="team-experts__carousel">
        <button class="carousel-btn carousel-btn--prev" aria-label="Предыдущий слайд">«</button>
        <div class="experts-window">
            <div class="experts-list">
                ' . br_clean($content) . '
            </div>
        </div>
        <button class="carousel-btn carousel-btn--next" aria-label="Следующий слайд">»</button>
    </div>';
});

add_shortcode('smpl_expert_card', function($atts, $content = null) {

    $atts = shortcode_atts([
        'img' => 'Male User.png',
        'alt' => 'Эксперт',
    ], $atts);

    $img_url = esc_url(get_template_directory_uri() . '/static/img/img-test-case-page/' . $atts['img']);

    return '
    <div class="expert-card">
        <div class="expert-avatar">
            <img src="' . $img_url . '" alt="' . esc_attr($atts['alt']) . '" class="avatar-placeholder">
        </div>
        ' . br_clean($content) . '
    </div>';
});

add_shortcode('smpl_expert_name', function($atts, $content = null) {
    return '<h3 class="expert-name">' . br_clean($content) . '</h3>';
});

add_shortcode('smpl_expert_desc', function($atts, $content = null) {
    return '<p class="expert-description">' . br_clean($content) . '</p>';
});