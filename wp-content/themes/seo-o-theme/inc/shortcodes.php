<?php
if ( ! defined('ABSPATH') ) { exit; }

/**
 * Пример: [seo-o_info text="Привет"]
 * Выведет безопасный блок с текстом и названием сайта.
 * Подробнее о шорткодах: https://wp-kama.ru/handbook/codex/shortcodes
 */
add_shortcode('seo-o_info', function ($atts = [], $content = null) {
  $atts = shortcode_atts([
    'text' => ''
  ], $atts, 'seo-o_info');

  $site = get_bloginfo('name');
  $text = wp_kses_post($atts['text']);

  ob_start(); ?>
  <div class="seo-o-info">
    <strong class="seo-o-info__title"><?php echo esc_html($site); ?></strong>
    <?php if ($text): ?>
      <p class="seo-o-info__text"><?php echo $text; ?></p>
    <?php endif; ?>
  </div>
  <?php return ob_get_clean();
});

function br_clean($content) {
    $content = do_shortcode($content);
    $content = preg_replace('/<br\s*\/?>/i', '', $content);
    return trim($content);
}

require_once get_template_directory() . '/inc/shortcodes/main_banner.php';
require_once get_template_directory() . '/inc/shortcodes/problems_section.php';
require_once get_template_directory() . '/inc/shortcodes/solutions_section.php';
require_once get_template_directory() . '/inc/shortcodes/expertiza_section.php';
require_once get_template_directory() . '/inc/shortcodes/cases_section.php';
require_once get_template_directory() . '/inc/shortcodes/feedback_section.php';
require_once get_template_directory() . '/inc/shortcodes/service_section.php';
require_once get_template_directory() . '/inc/shortcodes/about_section.php';
require_once get_template_directory() . '/inc/shortcodes/experts_section.php';
require_once get_template_directory() . '/inc/shortcodes/guarantees_section.php';
require_once get_template_directory() . '/inc/shortcodes/services_page.php';
require_once get_template_directory() . '/inc/shortcodes/factors_section.php';
require_once get_template_directory() . '/inc/shortcodes/status_section.php';
require_once get_template_directory() . '/inc/shortcodes/consultation_section.php';
require_once get_template_directory() . '/inc/shortcodes/client_info_section.php';
require_once get_template_directory() . '/inc/shortcodes/solution_section.php';
require_once get_template_directory() . '/inc/shortcodes/results_section.php';
require_once get_template_directory() . '/inc/shortcodes/position_growth_section.php';
require_once get_template_directory() . '/inc/shortcodes/client_testimonial_section.php';
require_once get_template_directory() . '/inc/shortcodes/seo_process_section.php';
require_once get_template_directory() . '/inc/shortcodes/text_section.php';