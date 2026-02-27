<?php

add_shortcode('text_block', function($atts, $content = null) {
    return '<section class="text-block"><div class="_container">
                '. br_clean($content) .'
            </div></section>';
});

add_shortcode('text_block_bg_low', function($atts, $content = null) {
    return '<section class="text-block_bg_low"><div class="_container">
                '. br_clean($content) .'
            </div></section>';
});

add_shortcode('text_block_title', function($atts, $content = null) {
    return '<h2 class="text-block__title">' . do_shortcode($content) . '</h2>';
});

add_shortcode('text_block_text', function($atts, $content = null) {
    return '<p class="text-block__text">' . do_shortcode($content) . '</p>';
});
