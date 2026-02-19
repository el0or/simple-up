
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
