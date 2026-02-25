<?php
add_shortcode('problems_section', function($atts, $content = null) {
    ob_start(); ?>
    <section class="problems">
        <div class="_container">
            <?php echo br_clean($content); ?>
        </div>
    </section>
    <?php
    return ob_get_clean();
});

add_shortcode('problems_title', function($atts, $content = null) {
    return '<h2 class="problems__title">' . br_clean($content) . '</h2>';
});

add_shortcode('problems_grid', function($atts, $content = null) {
    return '<div class="problems__grid">' . br_clean($content) . '</div>';
});

add_shortcode('problem_card', function($atts, $content = null) {
    static $i = 0;
    $i++;

    $is_even = $i % 2 === 0;
    $bg = $is_even ? '#7C55AE' : '';
    $border = $is_even ? '0' : '1px solid rgba(255,255,255,0.35)';

    ob_start(); ?>
    <div class="problem-card" style="background:<?php echo esc_attr($bg); ?>;border:<?php echo esc_attr($border); ?>;">
        <?php echo br_clean($content); ?>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('problem_card_title', function($atts, $content = null) {
    return '<h3 class="problem-card__title">' . br_clean($content) . '</h3>';
});

add_shortcode('problem_card_subtitle', function($atts, $content = null) {
    return '<p class="problem-card__subtitle">' . br_clean($content) . '</p>';
});

add_shortcode('problem_card_image', function($atts, $content = null) {
    $img = get_template_directory_uri();
    return '
        <div class="problem-card__image">
            <img src="' . esc_url($img) . '" alt="">
        </div>';
});

add_shortcode('problems_conclusion', function($atts, $content = null) {
    ob_start(); ?>
    <div class="conclusion">
        <?php echo br_clean($content); ?>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('conclusion_text', function($atts, $content = null) {
    ob_start(); ?>
    <div class="conclusion__content">
        <p class="conclusion__text"><?php echo do_shortcode($content); ?></p>
        <div class="card__badge__conclusion" aria-hidden="true">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/img-test-case-page/Arrow_left.svg" alt="" class="card__icon_conclusion">
        </div>
    </div>
    <?php
    return ob_get_clean();
});

add_shortcode('problem_card_image', function($atts, $content = null) {
    $img = !empty($content) ? trim($content) : '';
    return '<div class="problem-card__image">
        <img src="' . esc_url($img) . '" alt="">
    </div>';
});

add_shortcode('conclusion_image', function($atts, $content = null) {
    $img = !empty($content) ? trim($content) : '';
    return '<div class="conclusion__image">
        <img src="' . esc_url($img) . '" alt="">
    </div>';
});

add_shortcode('conclusion_icon', function($atts, $content = null) {
    $img = !empty($content) ? trim($content) : '';
    return '<div class="card__badge__conclusion" aria-hidden="true">
        <img src="' . esc_url($img) . '" alt="" class="card__icon_conclusion">
    </div>';
});