<?php

add_shortcode('services_status_block', function($atts, $content = null) {
    return '<div class="_container"><div class="status">' . br_clean($content) . '</div></div>
    <script>
    (function() {
        function initAccordion() {
            var blocks = document.querySelectorAll(\'.status .status_block\');
            blocks.forEach(function(block) {
                block.addEventListener(\'click\', function() {
                    if (window.innerWidth <= 768) this.classList.toggle(\'active\');
                });
            });
        }
        if (document.readyState === \'loading\') {
            document.addEventListener(\'DOMContentLoaded\', initAccordion);
        } else {
            setTimeout(initAccordion, 0);
        }
        window.addEventListener(\'resize\', function() {
            if (window.innerWidth > 768) {
                document.querySelectorAll(\'.status_block.active\').forEach(function(b) { b.classList.remove(\'active\'); });
            }
        });
    })();
    </script>';
});

add_shortcode('smpl_screen_red', function($atts, $content = null) {
    return '<div class="status_block status_block_red">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_yellow', function($atts, $content = null) {
    return '<div class="status_block status_block_yellow">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_green', function($atts, $content = null) {
    return '<div class="status_block status_block_green">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_title', function($atts, $content = null) {
    return '<div class="title"><p>' . br_clean($content) . '</p></div>';
});

add_shortcode('services_status_item_content', function($atts, $content = null) {
    return '<div class="content">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_description', function($atts, $content = null) {
    return '<div class="description">' . br_clean($content) . '</div>';
});

add_shortcode('services_status_item_final', function($atts, $content = null) {
    return '<div class="final_description">' . br_clean($content) . '</div>';
});