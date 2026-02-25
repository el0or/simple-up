</main>

<footer itemscope itemtype="http://schema.org/WPFooter" class="footer">
  <div itemscope itemtype="http://schema.org/Organization" class="footer__container _container">
    <div class="footer__body">
      <div class="footer_left-side">
        <div class="footer__logo">
          <div class="logo_text">
            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
          </div>
        </div>

        <div class="social_rights_container">
          <div class="footer__contact footer-contact">
            <div class="footer_tel-list">
              <div class="footer-contact__tel">
                <div class="footer_phone">
                  <p class="footer_text">© 2018–2025. Веб студия «Simple-Up» Все права защищены</p>
                </div>
              </div>
            </div>
          </div>

          <div class="footer_icons">
            <a href="https://t.me/<?php echo esc_html(get_option('topland_tg')); ?>">
              <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_telegram.svg" alt="Telegram">
            </a>
            <a href="https://wa.me/<?php echo esc_html(get_option('topland_wa')); ?>">
              <img src="<?php echo get_template_directory_uri() ?>/assets/img/header_whatsapp.svg" alt="WhatsApp">
            </a>
          </div>

          <a href="/privacy-policy">
            <div class="rights_text">Политика конфиденциальности</div>
          </a>
        </div>
      </div>

      <div class="footer__navigation">
        <?php
          wp_nav_menu( array(
            'container'       => 'nav',
            'container_class' => 'footer__menu menu-footer',
            'menu_class'      => 'menu-footer__list',
            'fallback_cb'     => 'wp_page_menu',
            'link_class'      => 'menu-footer__link',
            'theme_location'  => 'footer_menu',
            'add_li_class'    => 'menu-footer__item'
          ) );
        ?>
      </div>

      <div class="footer_right_side">
        <div class="footer-contact__title">Контакты</div>

        <div class="footer__contact footer-contact">
          <div class="footer_tel-list">
            <div class="footer_phone">+7 950 853 17 84</div>
            <div class="work_time">пн-пт с 9:00 до 18:00</div>
          </div>

          <div itemprop="address" itemscope itemtype="http://schema.org/PostalAddress" class="footer__adress">
            <span itemprop="addressLocality">г. <?php echo esc_html(get_option('topland_city')); ?>, <?php echo esc_html(get_option('topland_street')); ?></span><br>
          </div>

          <div class="footer__adress__email">
            <a itemprop="email" href="mailto:<?php echo esc_attr(get_option('topland_email')); ?>">
              <?php echo esc_html(get_option('topland_email')); ?>
            </a>
          </div>
        </div>

        <div class="footer_button">
          <a href="/contacts" class="button">
            <div class="button_content">Оставить заявку</div>
          </a>
        </div>

        </div>
      </div>  
    </div>
          <?php
            // $args = array(
            //   'container'       => 'nav',          
            //   'container_class' => 'header__menu menu',           
            //   'menu_class'      => 'menu__list',          
            //   'fallback_cb'     => 'wp_page_menu',            
            //   'link_class'     => 'menu__link',           
            //   'theme_location'  => 'main_menu',
            //   'add_li_class'    => 'menu__item',
            //   'container_atts'  => array(
            //     'role'      => 'navigation',
            //     'itemscope' => '',
            //     'itemtype'  => 'http://schema.org/SiteNavigationElement',
            //   ),     
            //   'items_wrap'  => '<ul itemprop="about" itemscope="" itemtype="http://schema.org/ItemList" id="%1$s" class="%2$s">%3$s</ul>',
            //   'echo'          => false,               
            // );
            // $temp_menu = wp_nav_menu($args);
            // // $temp_menu = str_replace('<a', '<a itemprop="url" ', $temp_menu);
            // // $temp_menu = str_replace('<li', '<li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList" ', $temp_menu);
            // $temp_menu = str_replace('<ul class="sub-menu"', '<ul class="sub-menu" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList"', $temp_menu);
            // preg_match_all("~<a (.*?)>(.*)</a>~", $temp_menu, $matchesz);
            // foreach($matchesz[0] as $value){
            //   if(strpos($value, "<span") === false){
            //     $temp_value = preg_replace("~<a (.*?)>(.*)</a>~", "<a $1><span itemprop='name'>$2</span></a>", $value);

            //     $temp_menu = str_replace($value, $temp_value, $temp_menu);
            //   }else{
            //     $temp_value = str_replace("<span", "<span itemprop='name'", $value);

            //     $temp_menu = str_replace($value, $temp_value, $temp_menu);
            //   }
            // }
            // echo $temp_menu;
          ?>
          
          <!-- <div class="cities">
            <span>Москва</span>
            <span>Сочи</span>
            <span>Новосибирск</span>
            <span>Ростов-на-Дону</span>
            <span>Уфа</span>
            <span>Красноярск</span>
            <span>Волгоград</span>
            <span>Краснодар</span>
            <span>Тюмень</span>
            <span>Тольятти</span>
            <span>Набережные Челны</span>
            <span>Казань</span>
            <span>Воронеж</span>
            <span>Екатеринбург</span>
            <span>Ижевск</span>
            <span>Краснодар</span>
            <span>Нижний Новгород</span>
            <span>Омск</span>
            <span>Пермь</span>
            <span>Самара</span>
            <span>Саратов</span>
            <span>Санкт-Петербург</span>
            <span>Челябинск</span>
          </div> -->
        </div>
    </footer>   
    <div id="cookie-popup" class="cookie-popup">
      <div class="cookie-text">
        Для улучшения работы сайта мы используем файлы cookie. Вы всегда можете отключить файлы cookie в настройках браузера.
      </div>
      <button id="cookie-accept" class="cookie-btn">Хорошо</button>
    </div>

    <!-- <div id="feedBack" class="smpl-modal">
      <div class="smpl-modal-dialog">
        <div class="smpl-modal-content">
          <div class="smpl-modal-body"> 
            <a href="#close" title="Close" class="smpl-modal-close">&times;</a>   
            <?php echo do_shortcode('[service_selection]'); ?>
          </div>
      </div>

    </div> -->
 </div>
 <script>
  document.addEventListener("DOMContentLoaded", function () {
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieAccept = document.getElementById('cookie-accept');

    if (localStorage.getItem('cookieAccepted') === 'true') {
      cookiePopup.style.display = 'none';
    }

    cookieAccept.addEventListener('click', function () {
      cookiePopup.style.display = 'none';
      localStorage.setItem('cookieAccepted', 'true');
    });
  });
</script>

</body>
</html>

<?php wp_footer(); ?>