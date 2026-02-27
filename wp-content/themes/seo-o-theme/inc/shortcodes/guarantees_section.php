<?php

add_shortcode('smpl_guarantees_block', function($atts, $content = null) {
    return '
    <section class="guarantees-approach">
        <div class="_container">
            ' . br_clean($content) . '
        </div>
    </section>';
});

add_shortcode('smpl_guarantees_title', function($atts, $content = null) {
    return '<h2 class="guarantees-approach__title">' . br_clean($content) . '</h2>';
});

add_shortcode('smpl_guarantees_grid', function($atts, $content = null) {
    return '<div class="guarantees-grid">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_guarantee_card', function($atts, $content = null) {
    static $i = 0;
    $i++;

    return '
    <div class="guarantee-card">
        <div class="guarantee-number">' . $i . '</div>
        <div class="guarantee-content">
            ' . br_clean($content) . '
        </div>
    </div>';
});

add_shortcode('smpl_guarantee_title', function($atts, $content = null) {
    return '<h3 class="guarantee-title">' . br_clean($content) . '</h3>';
});

add_shortcode('smpl_guarantee_subtitle', function($atts, $content = null) {
    return '<p class="guarantee-subtitle">' . br_clean($content) . '</p>';
});