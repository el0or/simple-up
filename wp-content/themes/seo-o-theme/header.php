<!DOCTYPE html>
<html lang="ru">
<head itemscope itemtype="http://schema.org/WPHeader">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gassets.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500&display=block" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,opsz,wght@0,6..12,200..1000;1,6..12,200..1000&display=swap" rel="stylesheet">
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport"
    content="width=device-width, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0, user-scalable=no"/>
<?php wp_head(); ?>
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <!-- Desktop Version -->
            <div class="header__container _container xs-hide">
                <div class="header_wrapper">
                    <div class="header__logo<?php echo !is_front_page() ? '" style="cursor: pointer" onclick="window.location.href=\'/\'"' : '"'; ?>>
                        <div class="logo_text">
                            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
                        </div>
                    </div>
                    
                    <nav class="header__menu menu">
                        <?php
                        wp_nav_menu(array(
                            'container'       => false,
                            'menu_class'      => 'menu__list',
                            'fallback_cb'     => false,
                            'theme_location'  => 'main_menu',
                            'add_li_class'    => 'menu__item',
                            'link_before'     => '',
                            'link_after'      => '',
                            'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
                        ));
                        ?>
                    </nav>
                    
                    <div class="header__contact">
                        <div class="header__brands_wrap">
                            <a href="https://t.me/<?php echo esc_html(get_option('topland_tg')); ?>" target="_blank" class="fbTelegaIcon" onclick="ym(92542014,'reachGoal','клик по телеге в шапке'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_telegram.svg" alt="Telegram">
                            </a>
                            <a href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank" class="header_contact_href" onclick="ym(92542014,'reachGoal','Задайте вопрос в What'sApp'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_whatsapp.svg" alt="WhatsApp">
                            </a>
                        </div>
                        <div class="header__hrVert"></div>
                        <div class="header__contact_telefon">
                            <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"
                                onclick="ym(92542014,'reachGoal','<?php echo esc_js(get_option('topland_phone')); ?>'); return true;">
                                <?php echo esc_html(get_option('topland_phone')); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Version -->
            <div class="header__container _container xs-show">
                <div class="header_wrapper">
                    <div class="header__burger">
                        <span></span>
                    </div>
                    <div class="header__logo<?php echo !is_front_page() ? '" style="cursor: pointer" onclick="window.location.href=\'/\'"' : '"'; ?>>
                        <div class="logo_text">
                            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
                        </div>
                    </div>
                    <div class="header__contact">
                        <div class="header__brands_wrap">
                            <a href="https://t.me/<?php echo esc_html(get_option('topland_tg')); ?>" target="_blank" class="fbTelegaIcon" onclick="ym(92542014,'reachGoal','клик по телеге в шапке'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_telegram.svg" alt="Telegram">
                            </a>
                            <a href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank" class="header_contact_href" onclick="ym(92542014,'reachGoal','Задайте вопрос в What'sApp'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_whatsapp.svg" alt="WhatsApp">
                            </a>
                        </div>
                        <div class="header__hrVert"></div>
                        <div class="header__contact_telefon">
                            <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"
                                onclick="ym(92542014,'reachGoal','<?php echo esc_js(get_option('topland_phone')); ?>'); return true;">
                                <?php echo esc_html(get_option('topland_phone')); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <nav class="header__menu menu">
                <div class="menu__header">
                    <div class="menu__close">
                        <span></span>
                    </div>
                    <div class="header__logo<?php echo !is_front_page() ? '" style="cursor: pointer" onclick="window.location.href=\'/\'"' : '"'; ?>>
                        <div class="logo_text">
                            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
                        </div>
                    </div>
                    <div class="header__contact">
                        <div class="header__brands_wrap">
                            <a href="https://t.me/<?php echo esc_html(get_option('topland_tg')); ?>" target="_blank" class="fbTelegaIcon" onclick="ym(92542014,'reachGoal','клик по телеге в шапке'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_telegram.svg" alt="Telegram">
                            </a>
                            <a href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank" class="header_contact_href" onclick="ym(92542014,'reachGoal','Задайте вопрос в What'sApp'); return true;">
                                <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_whatsapp.svg" alt="WhatsApp">
                            </a>
                        </div>
                        <div class="header__hrVert"></div>
                        <div class="header__contact_telefon">
                            <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"
                                onclick="ym(92542014,'reachGoal','<?php echo esc_js(get_option('topland_phone')); ?>'); return true;">
                                <?php echo esc_html(get_option('topland_phone')); ?>
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                wp_nav_menu(array(
                    'container'       => false,
                    'menu_class'      => 'menu__list',
                    'fallback_cb'     => false,
                    'theme_location'  => 'main_menu',
                    'add_li_class'    => 'menu__item',
                    'link_before'     => '',
                    'link_after'      => '',
                    'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
                ));
                ?>
            </nav>
            
            <hr class="header__hr">
        </header>
    </div>
<main class="page">
    <?php if (!is_front_page()) {
        seo_o_breadcrumbs();
    } ?>
    
