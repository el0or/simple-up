<?php

add_shortcode('smpl_expertiza_section', function($atts, $content = null) {
    return '
        <section class="expertiza">
            <div class="container-expertiza">
                ' . br_clean($content) . '
            </div>
        </section>
    ';
});

add_shortcode('smpl_expertiza_title', function($atts, $content = null) {
    return '<h2 class="expertiza__title">' . br_clean($content) . '</h2>';
});

add_shortcode('smpl_expertiza_carousel', function($atts, $content = null) {
    return '
        <div class="swiper expertiza-swiper" id="autoCarousel">
            <div class="swiper-wrapper">
                ' . br_clean($content) . '
            </div>

            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
            <div class="swiper-pagination"></div>
        </div>
    ';
});

add_shortcode('smpl_expertiza_card', function($atts, $content = null) {
    return '
        <div class="swiper-slide">
            <div class="card__container">
                ' . br_clean($content) . '
            </div>
        </div>
    ';
});

add_shortcode('smpl_expertiza_card_title', function($atts, $content = null) {
    return '<span class="card__title">' . br_clean($content) . '</span>';
});

add_shortcode('smpl_expertiza_card_content', function($atts, $content = null) {
    return '<article class="card-expertiza">' . br_clean($content) . '</article>';
});

add_shortcode('smpl_expertiza_card_badge', function() {
    $img = get_template_directory_uri() . '/static/img/img-test-case-page/Arrow_left.svg';
    return '
        <div class="card__badge" aria-hidden="true">
            <img src="' . esc_url($img) . '" alt="" class="card__icon">
        </div>
    ';
});

add_shortcode('smpl_expertiza_card_text', function($atts, $content = null) {
    return '<p class="card__text">' . br_clean($content) . '</p>';
});

add_shortcode('promo_form', function($atts, $content = null) {
    return '<div class="_container"><div class="promo-form">' . br_clean($content) . '</div></div>';
});

add_shortcode('promo_form_text', function($atts, $content = null) {
    return '<div class="promo-form__text">' . br_clean($content) . '</div>';
});

add_shortcode('promo_form_title', function($atts, $content = null) {
    return '<h2 class="form_text_title">' . esc_html($content) . '</h2>';
});

add_shortcode('promo_form_description', function($atts, $content = null) {
    return '<p class="form_text_description">' . esc_html($content) . '</p>';
});

add_shortcode('promo_form_body', function($atts, $content = null) {
    return '<div class="promo-form__form">' . br_clean($content) . '</div>';
});

add_shortcode('promo_form_row', function($atts, $content = null) {
    return '<div class="promo-form__row">' . br_clean($content) . '</div>';
});

add_shortcode('promo_input', function($atts) {
    $type = isset($atts['type']) ? esc_attr($atts['type']) : 'text';
    $name = isset($atts['name']) ? esc_attr($atts['name']) : '';
    $placeholder = isset($atts['placeholder']) ? esc_attr($atts['placeholder']) : '';
    $required = isset($atts['required']) ? 'required' : '';
    return '<input type="' . $type . '" name="' . $name . '" placeholder="' . $placeholder . '" ' . $required . '>';
});

add_shortcode('promo_select', function($atts, $content = null) {
    $name = isset($atts['name']) ? esc_attr($atts['name']) : 'contact_method';
    return '<select name="' . $name . '">' . br_clean($content) . '</select>';
});

add_shortcode('promo_option', function($atts, $content = null) {
    $disabled = isset($atts['disabled']) ? 'disabled' : '';
    $selected = isset($atts['selected']) ? 'selected' : '';
    $value = isset($atts['value']) ? esc_attr($atts['value']) : '';
    return '<option value="' . $value . '" ' . $disabled . ' ' . $selected . '>' . esc_html($content) . '</option>';
});

add_shortcode('promo_checkbox', function($atts, $content = null) {
    return '<label class="promo-form__checkbox">
                <input type="checkbox" name="policy_checkbox" required>
                <span class="checkmark"></span>
                <span class="policy_text">' . esc_html($content) . '</span>
            </label>';
});

add_shortcode('promo_button_block', function($atts, $content = null) {
    return '<div class="policy_button">' . br_clean($content) . '
        <div class="policy_button_blur">
            <div class="case_button_blur"></div>
        </div>
    </div>';
});

add_shortcode('promo_submit', function($atts, $content = null) {
    return '<button type="submit" class="promo-form__submit">' . esc_html($content) . '</button>';
});