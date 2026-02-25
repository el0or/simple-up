<?php
// Главный шорткод для секции "Отзывы"
function feedback_carousel_shortcode($atts, $content = null) {
    ob_start();
    ?>
    <section class="feedback">
        <div class="_container">
            <h2 class="feedback__title">
                Отзывы
            </h2>
            <div class="bg-bars-feedback" aria-hidden="true"></div>
            <div class="feedback-carousel swiper feedback-swiper">
                <div class="swiper-wrapper">
                    <?php echo do_shortcode($content); ?>
                </div>
            </div>
        </div>
    </section>
    <?php
    return ob_get_clean();
}
add_shortcode('feedback_carousel', 'feedback_carousel_shortcode');

// Контейнер с карточками (слайды внутри swiper-wrapper)
function feedback_cards_shortcode($atts, $content = null) {
    return do_shortcode($content);
}
add_shortcode('feedback_cards', 'feedback_cards_shortcode');

// Отдельная карточка
function feedback_card_shortcode($atts, $content = null) {
    static $i = 0;
    $i++;

    $is_even = $i % 2 === 0;
    $bg = $is_even ? '#7C55AE' : '';
    $border = $is_even ? '0' : '1px solid rgba(255,255,255,0.35)';
    $btn_border = $is_even ? '1px solid #fff' : 'none';
    $img = get_template_directory_uri() . '/assets/img/img-test-case-page/Group2011.png';

    return '
        <div class="swiper-slide">
        <div class="feedback-card" style="background:' . esc_attr($bg) . '; border:' . esc_attr($border) . ';">
            <div class="feedback-card-text">' . do_shortcode($content) . '</div>
            <div class="feedback-card-btn_img">
                <button class="feedback-card__button" style="border:' . esc_attr($btn_border) . ';">Читать далее</button>
                <div class="feedback-card-user_image">
                    <img loading="lazy" src="' . esc_url($img) . '" alt="user">
                </div>
            </div>
        </div>
        </div>';
}
add_shortcode('feedback_card', 'feedback_card_shortcode');

// Заголовок карточки
function feedback_card_title_shortcode($atts, $content = null) {
    return '<h2 class="feedback-card__title">' . do_shortcode($content) . '</h2>';
}
add_shortcode('feedback_card_title', 'feedback_card_title_shortcode');

// Текст карточки
function feedback_card_text_shortcode($atts, $content = null) {
    return '<p class="feedback-card__subtitle">' . do_shortcode($content) . '</p>';
}
add_shortcode('feedback_card_text', 'feedback_card_text_shortcode');
