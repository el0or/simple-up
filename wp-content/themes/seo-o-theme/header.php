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

    <!-- Yandex.Metrika counter -->
    <script type="text/javascript">
        (function (m, e, t, r, i, k, a) {
            m[i] = m[i] || function () {
                (m[i].a = m[i].a || []).push(arguments)
            };
            m[i].l = 1 * new Date();
            for (var j = 0; j < document.scripts.length; j++) {
                if (document.scripts[j].src === r) {
                    return;
                }
            }
            k = e.createElement(t), a = e.getElementsByTagName(t)[0], k.async = 1, k.src = r, a.parentNode.insertBefore(k, a)
        })
        (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

        ym(92542014, "init", {
            clickmap: true,
            trackLinks: true,
            accurateTrackBounce: true,
            webvisor: true
        });
    </script>
    <noscript>
        <div><img src="https://mc.yandex.ru/watch/89228436" style="position:absolute; left:-9999px;" alt=""/></div>
    </noscript>
    <!-- /Yandex.Metrika counter -->
	<script>
    const METRIKA_ID = 92542014; 
    function sendPhoneEvent(tel) {
      if (window.ym) {
        window.ym(METRIKA_ID, 'reachGoal', 'telCopied', { tel });
      }
    }
    function handlePhoneCopy(event) {
      const copiedText = window.getSelection().toString();
      const isValidPhoneNumber = /^\+7\d{10}$/.test(copiedText);
      if (isValidPhoneNumber) {
        sendPhoneEvent(copiedText);
      }
    }
    document.addEventListener('copy', handlePhoneCopy);
    function handlePhoneRightClick(event) {
      const target = event.target;
      if (event.button === 2 && target.tagName === 'A' && target.getAttribute('href') && target.getAttribute('href').startsWith('tel:')) {
        const tel = target.getAttribute('href').replace(/^tel:/, '');
        const isValidPhoneNumber = /^\+7\d{10}$/.test(tel);
  
        if (isValidPhoneNumber) {
          sendPhoneEvent(tel);
        }
      }
    }
  
    document.addEventListener('contextmenu', handlePhoneRightClick);
  
    // email
    function sendEmailEvent(email) {
      if (window.ym) {
        window.ym(METRIKA_ID, 'reachGoal', 'emailCopied', { email });
      }
    }
    function handleEmailCopy(event) {
      const copiedText = window.getSelection().toString();
      const isEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(copiedText);
  
      if (isEmail) {
        sendEmailEvent(copiedText);
      }
    }
  
    document.addEventListener('copy', handleEmailCopy);
    function handleEmailRightClick(event) {
      const target = event.target;
  
      if (event.button === 2 && target.tagName === 'A' && target.getAttribute('href') && target.getAttribute('href').startsWith('mailto:')) {
        const email = target.getAttribute('href').substring(7);
  
        if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          sendEmailEvent(email);
        }
      }
    }
  
    document.addEventListener('contextmenu', handleEmailRightClick);
  </script>
  
    <?php wp_head(); ?>
</head>
<body>
    <div class="wrapper">
        <header class="header">
            <div class="header__container _container xs-hide">
                <div class="header_wrapper">
                    <div class="header__burger">
                        <span></span>
                    </div>
                    <div class="header__logo" style="cursor: pointer" onclick="window.location.href='/'">
                        <div class="logo_text">
                            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
                        </div>
                    </div>
                        <?php
                            $args = array(
                                'container' => 'nav',
                                'container_class' => 'header__menu menu desctop',
                                'menu_class' => 'menu__list',
                                    'fallback_cb' => 'wp_page_menu',
                                'link_class' => 'menu__link',
                                'theme_location' => 'main_menu',
                                'add_li_class' => 'menu__item',
                                'container_atts' => array(
                                    'role' => 'navigation',
                                    'itemscope' => '',
                                    'itemtype' => 'http://schema.org/SiteNavigationElement',
                                ),
                                'items_wrap' => '<ul itemprop="about" itemscope="" itemtype="http://schema.org/ItemList" id="%1$s" class="%2$s">%3$s</ul>',
                                'echo' => false,
                            );
    $temp_menu = wp_nav_menu($args);
                                
    $doc = new DOMDocument();
    libxml_use_internal_errors(true);
    $doc->loadHTML(mb_convert_encoding($temp_menu, 'HTML-ENTITIES', 'UTF-8'));
    libxml_clear_errors();

    $xpath = new DOMXPath($doc);
    $targetLinks = $xpath->query('.//a[contains(@class, "menu__link") and normalize-space(text())="Техническая поддержка сайта"]');

    foreach ($targetLinks as $link) {
        $existingClass = $link->getAttribute('class');
        $link->setAttribute('class',  'header__menu__example__title');
    }

    // Ищем только вложенные подменю
    $nested_submenus = $xpath->query('//ul[contains(@class, "sub-menu")]//ul[contains(@class, "sub-menu")]');

    foreach ($nested_submenus as $submenu) {
        $parentLi = $submenu->parentNode;

        // Ищем исходную ссылку в родительском <li>
        $originalLink = $xpath->query('.//a[contains(@class, "menu__link")]', $parentLi)->item(0);
        $titleText = $originalLink ? $originalLink->textContent : 'Раздел';

        // Создаем контейнер для нового меню
        $rowDiv = $doc->createElement('ul');
        $rowDiv->setAttribute('class', 'header__menu__example__row');

        // Создаем заголовок как ссылку (<a>)
        $titleLink = $doc->createElement('a', htmlspecialchars($titleText));
        $titleLink->setAttribute('href', $originalLink ? $originalLink->getAttribute('href') : '#');
        $titleLink->setAttribute('class', 'menu__link'); // Можно оставить исходный класс или задать новый

        // Создаем <div>, который будет оборачивать <a>, и добавляем ему класс
        $titleDiv = $doc->createElement('div');
        $titleDiv->setAttribute('class', 'header__menu_example__title'); // Класс для div
        $titleDiv->appendChild($titleLink); // Вкладываем <a> внутрь <div>

        // Добавляем заголовок в структуру
        $rowDiv->appendChild($titleDiv);
        

        $itemsDiv = $doc->createElement('div');
        $itemsDiv->setAttribute('class', 'header__menu__example__items');

        // Проходимся по li внутри вложенного подменю
        foreach ($submenu->childNodes as $child) {
            if ($child->nodeName === 'li') {
                $a = $xpath->query('.//a', $child)->item(0);
                if ($a) {
                    // Создаем div.wave-text
                    $waveDiv = $doc->createElement('li');
                    $waveDiv->setAttribute('class', 'wave-text');

                    // Клонируем <a> и добавляем в wave-text
                    $clonedA = $a->cloneNode(true);
                    $waveDiv->appendChild($clonedA);
                    $itemsDiv->appendChild($waveDiv);
                }
            }
        }

        $rowDiv->appendChild($titleDiv);
        $rowDiv->appendChild($itemsDiv);

        // Вставляем перед родительским li и удаляем его
        $parentLi->parentNode->insertBefore($rowDiv, $parentLi);
        $parentLi->parentNode->removeChild($parentLi);
    }
    $aboutLinks = $xpath->query('//a[contains(@class, "menu__link") and normalize-space(text())="О нас"]');

    foreach ($aboutLinks as $aboutLink) {
        $aboutLi = $aboutLink->parentNode;
        $aboutUl = null;

        // Ищем его подменю
        foreach ($aboutLi->childNodes as $node) {
            if ($node->nodeName === 'ul' && strpos($node->getAttribute('class'), 'sub-menu') !== false) {
                $aboutUl = $node;
                break;
            }
        }

        if ($aboutUl) {
            // Создаем обертку под карточки
            $new_submenu = $doc->createElement('ul');
            $new_submenu->setAttribute('class','sub-menu');
            $cardsWrapper = $doc->createElement('div');
            $cardsWrapper->setAttribute('class', 'header__menu__card');

            $descriptions = array(
                "Отзывы" => "Реальные кейсы и отзывы клиентов, чьи сайты вышли в топ и увеличили продажи.",
                "Вакансии" => "Ищем SEO- и digital-специалистов. Работа над сильными проектами и рост в команде.",
                "Договор" => "Прозрачные условия: договор с KPI, сроками и гарантиями результата.",
                "Гарантии" => "Гарантируем рост позиций и трафика. Все обязательства — на бумаге.",
                "Прайс-лист" => "Цены на разработку и SEO с разбивкой по этапам. Без скрытых платежей."
            );
            foreach ($aboutUl->childNodes as $child) {
                if ($child->nodeName === 'li') {
                    $a = $xpath->query('.//a', $child)->item(0);
                    if ($a) {
                        // Заголовок из текста ссылки
                        $title = trim($a->textContent);
                        $href = $a->getAttribute('href');

                        $card = $doc->createElement('div');
                        $card->setAttribute('class', 'header__menu__example__card');

                        $titleDiv = $doc->createElement('div', htmlspecialchars($title));
                        $titleDiv->setAttribute('class', 'header__menu__example__card__title');

                                    
                         $description = isset($descriptions[$title]) ? $descriptions[$title] : "Описание для этого раздела недоступно.";

                        // Добавляем описание в текстовый блок
                        $textDiv = $doc->createElement('div', htmlspecialchars($description));
                        $textDiv->setAttribute('class', 'header__menu__example__card__text');

                        // Кнопка
                        $ctaDiv = $doc->createElement('div', 'Перейти');
                        $ctaDiv->setAttribute('class', 'header__menu__example__card__cta');
                        
                        // Обернуть карточку ссылкой
                        $cardLink = $doc->createElement('a');
                        $cardLink->setAttribute('href', $href);
                        $cardLink->setAttribute('style', 'text-decoration: none; color: inherit; display: block; height: 100%;');
                        $cardLink->appendChild($titleDiv);
                        $cardLink->appendChild($textDiv);
                        $cardLink->appendChild($ctaDiv);
                    

                        $card->appendChild($cardLink);
                        $cardsWrapper->appendChild($card);
                        $new_submenu->appendChild($cardsWrapper);
                        
                    }
                }
            }

            // Заменяем подменю на кастомный блок карточек
            $aboutLi->removeChild($aboutUl);
            $aboutLi->appendChild($new_submenu);
        }
    }

    echo $doc->saveHTML();
                    ?>

        
                <!-- <div class="header__location">
                    <div class="header__location_img"><img loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/img/location.svg" alt="location"/></div>
                    <div class="header__location_text">
                        <div id="dropdown">
                            <?php
                                $currentURL = $_SERVER['REQUEST_URI'];
                                $krasnodarURL1 = "/krasnodar/";
                                $krasnodarURL2 = "/krasnodar/prodvizhenie-sajtov-v-krasnodare/";
                                $krasnodarURL3 = "/krasnodar/razrabotka-sajtov-v-krasnodare/";
                                if ($currentURL === $krasnodarURL1 || $currentURL === $krasnodarURL2 || $currentURL === $krasnodarURL3) {
                                    echo '<span id="selectedCity">Краснодар</span>';
                                } else {
                                    echo '<span id="selectedCity">Ростов-на-Дону</span>';
                                }
                            ?>
                            <ul class="header_cities">
                                <li><a href="/">Ростов-на-Дону</a></li>
                                <li><a href="/krasnodar/">Краснодар</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->
                <div class="header__hrVert"></div>
                <div class="header__contact" style="flex-direction: row-reverse; align-items: center;">
                    <div class="header__contact_telefon">
                        <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"
                            onclick="ym(92542014,'reachGoal','<?php echo esc_js(get_option('topland_phone')); ?>'); return true;">
                            <?php echo esc_html(get_option('topland_phone')); ?>
                        </a>
                    </div>
                    <div class="header__brands_wrap" style="display: flex;gap: 7px; margin-right: 7px;justify-content:  space-evenly; align-items: center;">
                            <span class="fbTelegaIcon" style="display: flex;">
                                <a href="https://t.me/<?php echo esc_html(get_option('topland_tg')); ?>" target="_blank" onclick="ym(92542014,'reachGoal','клик по телеге в шапке'); return true;">
                                    <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_telegram.svg" alt="Telegram" style="width: 42px;height: 42px;">
                                </a>
                            </span>
                            <div class="header_contact_href"><a class="header__link" href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank"onclick="ym(92542014,'reachGoal','Задайте вопрос в What’sApp'); return true;">
                        <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_whatsapp.svg" style="width:42px; height: 42px;" alt="WhatsApp">        
                        </a>
                            
                        
                        </div>
                    </div>
                    <div class="header__contact_telefon-mob"><a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>" target="_blank"><i class="fa-solid fa-phone"></i></a></div>
                    <div class="header__contact_wa-mob"><a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>" onclick="ym(92542014,'reachGoal','+7 950 853-1784'); return true;" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></div>
                </div>
            </div>
        </div>
        <hr class="header__hr">
        <div class="header__container _container xs-show">
            <div class="header_wrapper">
                <div class="header__burger">
                    <span></span>
                </div>
                <?php
                    $args = array(
                        'container' => 'nav',
                        'container_class' => 'header__menu menu',
                        'menu_class' => 'menu__list',
                        'fallback_cb' => 'wp_page_menu',
                        'link_class' => 'menu__link',
                        'theme_location' => 'main_menu_mobile',
                        'add_li_class' => 'menu__item',
                        'container_atts' => array(
                            'role' => 'navigation',
                            'itemscope' => '',
                            'itemtype' => 'http://schema.org/SiteNavigationElement',
                        ),
                        'items_wrap' => '<ul itemprop="about" itemscope="" itemtype="http://schema.org/ItemList" id="%1$s" class="%2$s">%3$s</ul>',
                        'echo' => false,
                        );
                        $temp_menu = wp_nav_menu($args);
                        $temp_menu = str_replace('<ul class="sub-menu"', '<ul class="sub-menu" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList"', $temp_menu);
                        preg_match_all("~<a (.*?)>(.*)</a>~", $temp_menu, $matchesz);
                        foreach ($matchesz[0] as $value) {
                            if (strpos($value, "<span") === false) {
                                $temp_value = preg_replace("~<a (.*?)>(.*)</a>~", "<a $1><span itemprop='name'>$2</span></a>", $value);

                                $temp_menu = str_replace($value, $temp_value, $temp_menu);
                            } else {
                                $temp_value = str_replace("<span", "<span itemprop='name'", $value);
                                $temp_menu = str_replace($value, $temp_value, $temp_menu);
                            }
                        }
                    echo $temp_menu;
                ?>
                <div class="header__logo" style="cursor: pointer" onclick="window.location.href='/'">
                 
                    <div class="logo_text">
                        <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
                    </div>
                </div>
                <!-- <div class="header__location">
                    <div class="header__location_img">
                        <img loading="lazy" src="<?php echo get_template_directory_uri() ?>/assets/img/location.svg" alt="location"/>
                    </div>
                    <div class="header__location_text">
                        <div id="dropdown">
                            <?php
                                $currentURL = $_SERVER['REQUEST_URI'];
                                $krasnodarURL1 = "/krasnodar/";
                                $krasnodarURL2 = "/krasnodar/prodvizhenie-sajtov-v-krasnodare";
                                $krasnodarURL3 = "/krasnodar/razrabotka-sajtov-v-krasnodare";
                                if ($currentURL === $krasnodarURL1 || $currentURL === $krasnodarURL2 || $currentURL === $krasnodarURL3) {
                                    echo '<span id="selectedCity">Краснодар</span>';
                                } else {
                                    echo '<span id="selectedCity">Ростов-на-Дону</span>';
                                }
                            ?>
                            <ul class="header_cities">
                                <li><a href="/">Ростов-на-Дону</a></li>
                                <li><a href="/">Краснодар</a></li>
                            </ul>
                        </div>
                    </div>
                </div> -->

                <div class="header__hrVert"></div>
                <div class="header__contact">
                    <div class="header__contact_telefon">
                        <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>">
                            <?php echo esc_html(get_option('topland_phone')); ?>
                        </a>
                    </div>
                    <div class="header__contact_telefon-mob">
                        <a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"><i class="fa-solid fa-phone" target="_blank"></i></a>
                    </div>
                    <div class="header_contact_href">
                        <a class="header__link" href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank">Написать в
                            What’sApp</a>
                    </div>
                    <div class="header__contact_wa-mob">
                        <a href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>" target="_blank">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            <hr class="header__hr">
        </div>
    </header>
</div>
<main class="page">
    
