<?php

// Блок "В бизнесе выигрывают..." - обёртка секции (left)
add_shortcode('services_strategy_section_left', function($atts, $content = null) {
    return '<section class="strategy-section">' . br_clean($content) . '</section>';
});

// Блок "В бизнесе выигрывают..." - обёртка секции (right)
add_shortcode('services_strategy_section_right', function($atts, $content = null) {
    return '<section class="strategy-section-right">' . br_clean($content) . '</section>';
});

// Центральный блок стратегии (left)
add_shortcode('services_strategy_center_left', function($atts, $content = null) {
    return '<div class="strategy-center">' . br_clean($content) . '</div>';
});

// Центральный блок стратегии (right)
add_shortcode('services_strategy_center_right', function($atts, $content = null) {
    return '<div class="strategy-center-right">' . br_clean($content) . '</div>';
});

// Текстовый блок (left)
add_shortcode('services_strategy_text_block_left', function($atts, $content = null) {
    return '<div class="text_block">' . br_clean($content) . '</div>';
});

// Текстовый блок (right)
add_shortcode('services_strategy_text_block_right', function($atts, $content = null) {
    return '<div class="text_block-right">' . br_clean($content) . '</div>';
});

// Заголовок блока стратегии (left)
add_shortcode('services_strategy_title_left', function($atts, $content = null) {
    return '<div class="title">' . br_clean($content) . '</div>';
});

// Заголовок блока стратегии (right)
add_shortcode('services_strategy_title_right', function($atts, $content = null) {
    return '<div class="title-right">' . br_clean($content) . '</div>';
});

// Описание блока стратегии (left)
add_shortcode('services_strategy_description_left', function($atts, $content = null) {
    return '<div class="description">' . br_clean($content) . '</div>';
});

// Описание блока стратегии (right)
add_shortcode('services_strategy_description_right', function($atts, $content = null) {
    return '<div class="description-right">' . br_clean($content) . '</div>';
});

// Блок изображения (left)
add_shortcode('services_strategy_image_block_left', function($atts, $content = null) {
    $src = trim($content);
    if (!$src) return '';
    return '<div class="image_block"><img src="' . esc_url($src) . '" alt=""></div>';
});

// Блок изображения (right)
add_shortcode('services_strategy_image_block_right', function($atts, $content = null) {
    $src = trim($content);
    if (!$src) return '';
    return '<div class="image_block-right"><img src="' . esc_url($src) . '" alt=""></div>';
});

// Текст для элемента иконки
add_shortcode('services_strategy_circle_text', function($atts, $content = null) {
    return '<span>' . br_clean($content) . '</span>';
});

// Контейнер иконок (left)
add_shortcode('services_strategy_circles_left', function($atts, $content = null) {
    return '<div class="circle-container" id="circle">' . br_clean($content) . '</div>';
});

// Контейнер иконок (right)
add_shortcode('services_strategy_circles_right', function($atts, $content = null) {
    return '<div class="circle-container-right" id="circle-right">' . br_clean($content) . '</div>';
});

// Иконка для элемента (left)
add_shortcode('services_strategy_circle_icon_left', function($atts, $content = null) {
    $icon_src = trim($content);
    if (!$icon_src) return '';
    return '<div class="circle-icon"><img src="' . esc_url($icon_src) . '" alt=""></div>';
});

// Иконка для элемента (right)
add_shortcode('services_strategy_circle_icon_right', function($atts, $content = null) {
    $icon_src = trim($content);
    if (!$icon_src) return '';
    return '<div class="circle-icon-right"><img src="' . esc_url($icon_src) . '" alt=""></div>';
});

// Элемент иконки (left) - иконка должна быть перед текстом
add_shortcode('services_strategy_circle_item_left', function($atts, $content = null) {
    $content_processed = br_clean($content);
    return '<div class="circle-item">' . $content_processed . '</div>';
});

// Элемент иконки (right)
add_shortcode('services_strategy_circle_item_right', function($atts, $content = null) {
    return '<div class="circle-item-right">' . br_clean($content) . '</div>';
});

// Скрипт для позиционирования иконок (left)
add_shortcode('services_strategy_script_left', function($atts) {
    return '<script>
        const textBlock = document.querySelector(\'.text_block\');
        const circleContainer = document.getElementById(\'circle\');
        
        function positionCircle() {
            if (!textBlock || !circleContainer) return;
            const textRect = textBlock.getBoundingClientRect();
            const parentRect = textBlock.closest(\'.strategy-center\').getBoundingClientRect();
            let leftPos = textRect.right - parentRect.left - 50;
            if (window.innerWidth < 1250) leftPos = textRect.right - parentRect.left - 105;
            if (window.innerWidth < 1024) leftPos = textRect.right - parentRect.left - 135;
            circleContainer.style.left = leftPos + "px";
            circleContainer.style.top = (textRect.top - parentRect.top + textRect.height / 2) + "px";
            circleContainer.style.transform = "translateY(-50%)";
        }
        
        const container = circleContainer;
        const items = container ? container.querySelectorAll(\'.circle-item\') : [];
        const radiusX = container ? container.offsetWidth / 2 + 10 : 0;
        const radiusY = container ? container.offsetHeight / 2 + 60 : 0;
        const angles = [-Math.PI / 2, -Math.PI / 3.5, -Math.PI / 8, 0, Math.PI / 8, Math.PI / 3.5, Math.PI / 2];
        
        items.forEach(function(item, i) {
            const angle = angles[i];
            const x = radiusX * Math.cos(angle);
            const y = radiusY * Math.sin(angle) + (container ? container.offsetHeight / 2 : 0);
            item.style.left = x + "px";
            item.style.top = y + "px";
            item.style.transform = "translate(0, -50%)";
        });
        
        window.addEventListener(\'load\', positionCircle);
        window.addEventListener(\'resize\', positionCircle);
    </script>';
});

// Скрипт для позиционирования иконок (right)
add_shortcode('services_strategy_script_right', function($atts) {
    return '<script>
        const textBlockRight = document.querySelector(\'.text_block-right\');
        const circleContainerRight = document.getElementById(\'circle-right\');
        const sectionRight = document.querySelector(\'.strategy-section-right\');
        
        let svgLines = sectionRight.querySelector(\'.circle-lines\');
        if (!svgLines) {
            svgLines = document.createElementNS("http://www.w3.org/2000/svg", "svg");
            svgLines.classList.add("circle-lines");
            svgLines.setAttribute("width", "100%");
            svgLines.setAttribute("height", "100%");
            sectionRight.prepend(svgLines);
        }
        
        function positionCircleRight() {
            if (!textBlockRight || !circleContainerRight) return;
            const textRect = textBlockRight.getBoundingClientRect();
            const parentRect = textBlockRight.closest(\'.strategy-center-right\').getBoundingClientRect();
            let rightPos = parentRect.right - textRect.left - 60;
            if (window.innerWidth < 1250) rightPos = parentRect.right - textRect.left - 105;
            if (window.innerWidth < 1024) rightPos = parentRect.right - textRect.left - 135;
            circleContainerRight.style.right = rightPos + "px";
            circleContainerRight.style.top = (textRect.top - parentRect.top + textRect.height / 2) + "px";
            circleContainerRight.style.transform = "translateY(-50%)";
        }
        
        const itemsRight = circleContainerRight ? circleContainerRight.querySelectorAll(\'.circle-item-right\') : [];
        function placeLines() {
            if (!svgLines || !circleContainerRight) return;
            svgLines.innerHTML = "";
            const containerRect = circleContainerRight.getBoundingClientRect();
            const sectionRect = sectionRight.getBoundingClientRect();
            const centerX = containerRect.right - sectionRect.left;
            const centerY = containerRect.top - sectionRect.top + containerRect.height / 2;
            const radiusX = containerRect.width / 2 + 10;
            const radiusY = containerRect.height / 2 + 60;
            const angles = [-Math.PI / 2, -Math.PI / 3.5, -Math.PI / 8, 0, Math.PI / 8, Math.PI / 3.5, Math.PI / 2];
            
            itemsRight.forEach((item, i) => {
                const angle = angles[i];
                const x = radiusX * Math.cos(angle);
                const y = radiusY * Math.sin(angle) + containerRect.height / 2;
                item.style.right = x + "px";
                item.style.top = y + "px";
                item.style.transform = "translate(0, -50%)";
                
                const icon = item.querySelector(\'.circle-icon-right\');
                if (!icon) return;
                const iconRect = icon.getBoundingClientRect();
                const itemCenterX = iconRect.left - sectionRect.left + iconRect.width / 2;
                const itemCenterY = iconRect.top - sectionRect.top + iconRect.height / 2;
                
                const gradientId = "lineGradient-" + i;
                const defs = document.createElementNS("http://www.w3.org/2000/svg", "defs");
                const gradient = document.createElementNS("http://www.w3.org/2000/svg", "linearGradient");
                gradient.setAttribute("id", gradientId);
                gradient.setAttribute("gradientUnits", "userSpaceOnUse");
                gradient.setAttribute("x1", centerX);
                gradient.setAttribute("y1", centerY);
                gradient.setAttribute("x2", itemCenterX);
                gradient.setAttribute("y2", itemCenterY);
                
                const stop1 = document.createElementNS("http://www.w3.org/2000/svg", "stop");
                stop1.setAttribute("offset", "75%");
                stop1.setAttribute("stop-color", "#6025BF");
                const stop2 = document.createElementNS("http://www.w3.org/2000/svg", "stop");
                stop2.setAttribute("offset", "100%");
                stop2.setAttribute("stop-color", "#45256E");
                
                gradient.appendChild(stop1);
                gradient.appendChild(stop2);
                defs.appendChild(gradient);
                svgLines.appendChild(defs);
                
                const line = document.createElementNS("http://www.w3.org/2000/svg", "line");
                line.setAttribute("x1", centerX);
                line.setAttribute("y1", centerY);
                line.setAttribute("x2", itemCenterX);
                line.setAttribute("y2", itemCenterY);
                line.setAttribute("stroke", "url(#" + gradientId + ")");
                line.setAttribute("stroke-width", "3");
                svgLines.appendChild(line);
            });
        }
        
        window.addEventListener(\'load\', function() {
            positionCircleRight();
            setTimeout(placeLines, 50);
        });
        window.addEventListener(\'resize\', function() {
            positionCircleRight();
            placeLines();
        });
    </script>';
});

// Блок "Светофор" - обёртка
add_shortcode('services_status_block', function($atts, $content = null) {
    return '<div class="status">' . br_clean($content) . '</div>';
});

// Шорткоды для светофора 
add_shortcode('smpl_screen_red', function($atts, $content = null) {
    return '<div class="status_block status_block_red">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_yellow', function($atts, $content = null) {
    return '<div class="status_block status_block_yellow">' . br_clean($content) . '</div>';
});

add_shortcode('smpl_screen_green', function($atts, $content = null) {
    return '<div class="status_block status_block_green">' . br_clean($content) . '</div>';
});

// Заголовок элемента светофора
add_shortcode('services_status_item_title', function($atts, $content = null) {
    return '<div class="title"><p>' . br_clean($content) . '</p></div>';
});

// Контент элемента светофора
add_shortcode('services_status_item_content', function($atts, $content = null) {
    return '<div class="content">' . br_clean($content) . '</div>';
});

// Описание элемента светофора
add_shortcode('services_status_item_description', function($atts, $content = null) {
    return '<div class="description">' . br_clean($content) . '</div>';
});

// Финальное описание элемента светофора
add_shortcode('services_status_item_final', function($atts, $content = null) {
    return '<div class="final_description">' . br_clean($content) . '</div>';
});

// Блок "ПОЛУЧИТЬ КОНСУЛЬТАЦИЮ"
add_shortcode('services_consultation_block', function($atts, $content = null) {
    return '<div class="uslugi_contact">
                <div class="contact_block">' . br_clean($content) . '</div>
            </div>';
});

// Текстовая часть блока консультации
add_shortcode('services_consultation_text', function($atts, $content = null) {
    return '<div class="contact_text">' . br_clean($content) . '</div>';
});

// Заголовок блока консультации
add_shortcode('services_consultation_title', function($atts, $content = null) {
    return '<div class="contact_title">' . br_clean($content) . '</div>';
});

// Описание блока консультации
add_shortcode('services_consultation_description', function($atts, $content = null) {
    return '<div class="contact_description">' . br_clean($content) . '</div>';
});

// Кнопка блока консультации
add_shortcode('services_consultation_button', function($atts, $content = null) {
    $button_text = !empty($content) ? trim(br_clean($content)) : 'Получить консультацию';
    return '<a href="#feedBack" class="services_button smpl-modal-open" style="text-decoration: none; display: block;"><p class="button_text">' . esc_html($button_text) . '</p></a>';
});