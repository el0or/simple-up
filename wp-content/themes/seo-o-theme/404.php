<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header(); ?>

<div class="error-404-page">
    <div class="_container">
        <div class="error-404-content">
            <div class="error-404-number">404</div>
            <div class="error-404-title">Страница не найдена</div>
            <div class="error-404-text">К сожалению, запрашиваемая страница не существует или была перемещена.</div>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="error-404-button">Вернуться на главную</a>
        </div>
    </div>
</div>

<?php get_footer(); ?>
