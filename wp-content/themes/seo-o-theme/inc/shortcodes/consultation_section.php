<?php

add_shortcode('services_consultation_block', function($atts, $content = null) {
    return '<div class="_container"><div class="uslugi_contact">
                <div class="contact_block">' . br_clean($content) . '</div>
            </div></div>';
});

add_shortcode('services_consultation_text', function($atts, $content = null) {
    return '<div class="contact_text">' . br_clean($content) . '</div>';
});

add_shortcode('services_consultation_title', function($atts, $content = null) {
    return '<div class="contact_title">' . br_clean($content) . '</div>';
});

add_shortcode('services_consultation_description', function($atts, $content = null) {
    return '<div class="contact_description">' . br_clean($content) . '</div>';
});

add_shortcode('services_consultation_button', function($atts, $content = null) {
    $button_text = !empty($content) ? trim(br_clean($content)) : 'Получить консультацию';
    return '<a href="#feedBack" class="services_button smpl-modal-open" style="text-decoration: none; display: block;"><p class="button_text">' . esc_html($button_text) . '</p></a>';
});

add_shortcode('services_consultation_button_wrapper', function($atts, $content = null) {
    return '<div class="contact_button_uslugi">' . do_shortcode($content) . '</div>';
});