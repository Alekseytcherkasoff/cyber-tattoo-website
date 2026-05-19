<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

    <header>
      <div class="header-inner">
        <div class="header-logo">
          <img src="<?php echo get_template_directory_uri(); ?>/img/logo_cyber.png" />
          <h1 class="header-text">CYBER<br />MAGIC<br />TATTOO</h1>
        </div>
        <div class="nav">
          <div class="nav_svg">
            <svg width="97" height="58" viewBox="0 0 101 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="vk-logo">
              <g clip-path="url(#clip0_2_16)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M7.52944 7.02944C0.5 14.0589 0.5 25.3726 0.5 48V52C0.5 74.6274 0.5 85.9411 7.52944 92.9706C14.5589 100 25.8726 100 48.5 100H52.5C75.1274 100 86.4411 100 93.4706 92.9706C100.5 85.9411 100.5 74.6274 100.5 52V48C100.5 25.3726 100.5 14.0589 93.4706 7.02944C86.4411 0 75.1274 0 52.5 0H48.5C25.8726 0 14.5589 0 7.52944 7.02944ZM17.3752 30.4169C17.9168 56.4169 30.9167 72.0418 53.7084 72.0418H55.0003V57.1668C63.3753 58.0001 69.7082 64.1252 72.2498 72.0418H84.0835C80.8335 60.2085 72.2914 53.6668 66.9581 51.1668C72.2914 48.0835 79.7915 40.5835 81.5831 30.4169H70.8328C68.4995 38.6669 61.5836 46.1668 55.0003 46.8751V30.4169H44.2499V59.2501C37.5833 57.5835 29.1668 49.5002 28.7918 30.4169H17.3752Z" fill="white"/>
              </g>
              <defs>
                <clipPath id="clip0_2_16">
                  <rect width="100" height="100" fill="white" transform="translate(0.5)"/>
                </clipPath>
              </defs>
            </svg>
          </div>
          <nav class="nav-links">
            <a href="#" class="nav-link">+7 (905) 950-55-96</a>
            <a href="#" class="nav-link">info@cybmagtattoo.ru</a>
          </nav>
          <div class="btn-wr">
            <button class="phone-btn" id="callback-btn">Обратный звонок</button>
          </div>
        </div>

        <!-- Burger Menu -->
        <div class="m-menu">
          <input type="checkbox" id="menu-toggle-checkbox" />
          <label for="menu-toggle-checkbox" class="menu-toggle">☰</label>
          <label for="menu-toggle-checkbox" class="menu-overlay"></label>
          <div class="mobile-menu">
            <div class="header-inner">
              <a href="/" class="logos-wr">
                <svg width="97" height="58" viewBox="0 0 101 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="vk-logo">
                  <g clip-path="url(#clip0_2_16)">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M7.52944 7.02944C0.5 14.0589 0.5 25.3726 0.5 48V52C0.5 74.6274 0.5 85.9411 7.52944 92.9706C14.5589 100 25.8726 100 48.5 100H52.5C75.1274 100 86.4411 100 93.4706 92.9706C100.5 85.9411 100.5 74.6274 100.5 52V48C100.5 25.3726 100.5 14.0589 93.4706 7.02944C86.4411 0 75.1274 0 52.5 0H48.5C25.8726 0 14.5589 0 7.52944 7.02944ZM17.3752 30.4169C17.9168 56.4169 30.9167 72.0418 53.7084 72.0418H55.0003V57.1668C63.3753 58.0001 69.7082 64.1252 72.2498 72.0418H84.0835C80.8335 60.2085 72.2914 53.6668 66.9581 51.1668C72.2914 48.0835 79.7915 40.5835 81.5831 30.4169H70.8328C68.4995 38.6669 61.5836 46.1668 55.0003 46.8751V30.4169H44.2499V59.2501C37.5833 57.5835 29.1668 49.5002 28.7918 30.4169H17.3752Z" fill="white"/>
                  </g>
                  <defs>
                    <clipPath id="clip0_2_16">
                      <rect width="100" height="100" fill="white" transform="translate(0.5)"/>
                    </clipPath>
                  </defs>
                </svg>
              </a>
            </div>
            <nav>
              <ul>
                <li><a href="#">Наши работы</a></li>
                <li><a href="#">Наши кибер мастера</a></li>
                <li><a href="#">Наши контакты</a></li>
              </ul>
              <hr />
              <ul class="contacts-menu">
                <li><a href="#" class="nav-link gradient" id="callback-btn-mobile">Обратный звонок</a></li>
                <li><a href="#" class="nav-link">info@cybmagtattoo.ru</a></li>
                <li><a href="#" class="nav-link">+7 (905) 950-55-96</a></li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </header>

    <!-- экран 1 -->
    <section class="hero-wr">
      <div class="hero-text">
        <h1>Добро пожаловать в будущее</h1>
        <p>Здесь, в нашем салоне кибер магических татуировок, сливаются воедино передовые технологии и древнее искусство нательной живописи. Мы создаем не просто рисунки на коже - мы воплощаем ваши самые смелые идеи в уникальных цифровых орнаментах, оживающих под светом ламп.</p>
        <div class="hero_p">
          <p>Запишись на бесплатную консультацию и получи скидку 2000 рублей на первый сеанс</p>
        </div>
        <div class="hero-block_btn">
          <button class="hero-wr_btn" id="consult-btn">Записаться на консультацию</button>
        </div>
      </div>
      <img class="hero-wr_img" src="<?php echo get_template_directory_uri(); ?>/img/cyber_men.png" />
    </section>
    <div class="border_white"></div>

    <!-- экран 2 -->
    <div class="slider">
      <div class="slider_h1">
        <h1>Наши работы</h1>
      </div>
      <div class="cards">
        <label>
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/chip.png" /></div>
        </label>
        <label>
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/terminator.png" /></div>
        </label>
        <label>
          <div><img src="<?php echo get_template_directory_uri(); ?>/img/flowers.png" /></div>
        </label>
      </div>
      <button class="phone-btn">Смотреть все</button>
    </div>
    <div class="border_white"></div>

    <!-- экран 3 -->
    <div class="cyber_master">
      <div class="master_h1">
        <h1>Наши кибер мастера</h1>
      </div>
      <div class="cards_master">
        <label class="master_img">
          <div class="master_topblock">
            <img src="<?php echo get_template_directory_uri(); ?>/img/alex.png" />
            <button class="master-btn">Смотреть работы</button>
          </div>
          <div class="master_h1">
            <h2>Алекс</h2>
            <p>Опыт в тату 15 лет.<br />Художественное образование.<br />Знает все о символике и сигилах.</p>
          </div>
        </label>
        <label class="master_img">
          <div class="master_topblock">
            <img src="<?php echo get_template_directory_uri(); ?>/img/djuli.png" />
            <button class="master-btn">Смотреть работы</button>
          </div>
          <div class="master_h1">
            <h2>Джули</h2>
            <p>Опыт в тату 11 лет.<br />Училась в нью-йоркской академии тату.<br />Адепт магических наук.</p>
          </div>
        </label>
        <label class="master_img">
          <div class="master_topblock">
            <img src="<?php echo get_template_directory_uri(); ?>/img/ilya.png" />
            <button class="master-btn">Смотреть работы</button>
          </div>
          <div class="master_h1">
            <h2>Илья</h2>
            <p>Опыт в тату 27 лет.<br />Альфа в тату искусстве.<br />В прошлой жизни был Дамблдором.</p>
          </div>
        </label>
      </div>
    </div>
    <div class="border_white"></div>

    <!-- Попап -->
    <div class="popup-overlay" id="popup-overlay">
      <div class="popup">
        <button class="popup-close" id="popup-close">✕</button>
        <h2>Обратный звонок</h2>
        <p>Оставьте номер — мы перезвоним вам в течение 15 минут</p>
        <form class="popup-form" id="popup-form" method="post">
          <input type="text" name="name" placeholder="Ваше имя" required />
          <input type="tel" name="phone" placeholder="+7 (___) ___-__-__" required />
          <button type="submit" class="phone-btn">Отправить</button>
        </form>
      </div>
    </div>

    <!--footer-->
    <footer>
      <div class="footer-logo">
        <img src="<?php echo get_template_directory_uri(); ?>/img/logo_cyber.png" />
        <h1 class="footer-logo_text">CYBER<br />MAGIC<br />TATTOO</h1>
      </div>
      <div class="footer-contacts">
        <div class="footer-contacts_phone">
          <h1>Наши контакты:</h1>
          <p>+7 (905) 950-55-96<br />info@cybmagotatto.ru</p>
        </div>
        <div class="footer-contacts_address">
          <h1>Наш адрес:</h1>
          <p>Писарева, 58 (м. Гагаринская)<br />Ежедневно 10:00-21:00</p>
        </div>
      </div>
      <div class="footer-map">
        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Ad2241cebb72540ee4d90b1e158ad976d0816c09a0acda823822afef48a6cf117&amp;width=500&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>
      </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
