<?php
/**
 * Breadcrumbs function
 */

if ( ! defined('ABSPATH') ) { exit; }

function seo_o_breadcrumbs() {
    $home_text = 'Главная';
    $separator = '/';
    
    // Don't show breadcrumbs on homepage
    if (is_front_page()) {
        return;
    }
    
    echo '<nav class="breadcrumbs" aria-label="Breadcrumb">';
    echo '<div class="_container">';
    echo '<div class="breadcrumbs__container">';
    
    // Home link
    echo '<div class="breadcrumbs__item">';
    echo '<a href="' . esc_url(home_url('/')) . '" class="breadcrumbs__link">' . esc_html($home_text) . '</a>';
    echo '<span class="breadcrumbs__separator">' . esc_html($separator) . '</span>';
    echo '</div>';
    
    if (is_category()) {
        $category = get_queried_object();
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html($category->name) . '</span>';
        echo '</div>';
    } elseif (is_single()) {
        // Post category
        $categories = get_the_category();
        if (!empty($categories)) {
            echo '<div class="breadcrumbs__item">';
            echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '" class="breadcrumbs__link">' . esc_html($categories[0]->name) . '</a>';
            echo '<span class="breadcrumbs__separator">' . esc_html($separator) . '</span>';
            echo '</div>';
        }
        // Post title
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html(get_the_title()) . '</span>';
        echo '</div>';
    } elseif (is_page()) {
        $page = get_queried_object();
        if ($page->post_parent) {
            $ancestors = get_post_ancestors($page->ID);
            $ancestors = array_reverse($ancestors);
            foreach ($ancestors as $ancestor) {
                echo '<div class="breadcrumbs__item">';
                echo '<a href="' . esc_url(get_permalink($ancestor)) . '" class="breadcrumbs__link">' . esc_html(get_the_title($ancestor)) . '</a>';
                echo '<span class="breadcrumbs__separator">' . esc_html($separator) . '</span>';
                echo '</div>';
            }
        }
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html(get_the_title()) . '</span>';
        echo '</div>';
    } elseif (is_tag()) {
        $tag = get_queried_object();
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html($tag->name) . '</span>';
        echo '</div>';
    } elseif (is_author()) {
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html(get_the_author()) . '</span>';
        echo '</div>';
    } elseif (is_search()) {
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">Результаты поиска</span>';
        echo '</div>';
    } elseif (is_404()) {
        echo '<div class="breadcrumbs__item">';
        echo '<span class="breadcrumbs__link breadcrumbs__link--active">404</span>';
        echo '</div>';
    } elseif (is_archive()) {
        if (is_post_type_archive()) {
            $post_type = get_post_type_object(get_post_type());
            echo '<div class="breadcrumbs__item">';
            echo '<span class="breadcrumbs__link breadcrumbs__link--active">' . esc_html($post_type->labels->name) . '</span>';
            echo '</div>';
        } else {
            echo '<div class="breadcrumbs__item">';
            echo '<span class="breadcrumbs__link breadcrumbs__link--active">Архив</span>';
            echo '</div>';
        }
    }
    
    echo '</div>';
    echo '</div>';
    echo '</nav>';
}
