</main>

<footer class="footer">
  <div class="footer__container _container">
    <div class="footer__body">
      <div class="footer_left-side">
        <div class="footer__logo">
          <?php if (!is_front_page()) : ?><a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo-link"><?php endif; ?>
          <div class="logo_text">
            <img src="<?php echo get_template_directory_uri() ?>/assets/img/SimpleUp.svg" alt="SimpleUp">
          </div>
          <?php if (!is_front_page()) : ?></a><?php endif; ?>
        </div>

        <div class="social_rights_container">
          <div class="footer__contact footer-contact">
            <div class="footer_tel-list">
              <div class="footer-contact__tel">
                <div class="footer_phone">
                  <p class="footer_text">© 2018–2026. Веб студия «Simple-Up» Все права защищены</p>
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
        <nav class="footer__menu menu-footer">
          <ul class="menu-footer__list">
            <li class="menu-footer__item">
              <span class="menu-footer__link">Услуги</span>
              <?php
                wp_nav_menu( array(
                  'container'       => false,
                  'menu_class'      => 'sub-menu',
                  'fallback_cb'     => false,
                  'link_class'      => 'menu-footer__link',
                  'theme_location'  => 'footer_services_menu',
                  'add_li_class'    => 'menu-footer__item',
                  'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
                ) );
              ?>
            </li>
            <li class="menu-footer__item">
              <span class="menu-footer__link">О компании</span>
              <?php
                wp_nav_menu( array(
                  'container'       => false,
                  'menu_class'      => 'sub-menu',
                  'fallback_cb'     => false,
                  'link_class'      => 'menu-footer__link',
                  'theme_location'  => 'footer_about_menu',
                  'add_li_class'    => 'menu-footer__item',
                  'items_wrap'      => '<ul class="%2$s">%3$s</ul>',
                ) );
              ?>
            </li>
          </ul>
        </nav>
      </div>

      <div class="footer_right_side">
        <div class="footer-contact__title">Контакты</div>

        <div class="footer__contact footer-contact">
          <div class="footer_tel-list">
            <div class="footer_phone"><a href="tel:<?php echo esc_attr(get_option('topland_phone')); ?>"><?php echo esc_html(get_option('topland_phone')); ?></a></div>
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
</footer>   
    <div id="cookie-popup" class="cookie-popup">
      <div class="cookie-text">
        Для улучшения работы сайта мы используем файлы cookie. Вы всегда можете отключить файлы cookie в настройках браузера.
      </div>
      <button id="cookie-accept" class="cookie-btn">Хорошо</button>
    </div>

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