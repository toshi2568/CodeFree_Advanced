<!-- フッター -->
    <footer>
      <div class="footer">
        <div class="footer__nav">
          <?php
          wp_nav_menu(
            array(
              'menu_class'     => 'footer__nav-ul',
              'theme_location' => 'footer',
              'container'      => false,
            )
          );
          ?>
        </div>
        <div class="footer__logo">
          <a href="<?php echo esc_url(home_url('/')); ?>">
            <img src="<?php echo get_template_directory_uri(); ?>/img/logo-white.svg" alt="Logo">
          </a>
        </div>
        <div class="footer__copyright">
          <p>Copyright © 0000 KITAMURA music school Inc. <br class="sp">All Rights</p>
        </div>
        <div class="footer__sns">
          <ul>
            <li>
              <a href="https://x.com/" target="_blank" rel="noopener noreferrer">
                <div class="sns-link">
                  <img src="<?php echo get_template_directory_uri(); ?>/img/icon-twitter.svg" alt="twitter">
                </div>
              </a>
            </li>
            <li>
              <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer">
                <div class="sns-link">
                  <img src="<?php echo get_template_directory_uri(); ?>/img/icon-facebook.svg" alt="facebook">
                </div>
              </a>
            </li>
            <li>
              <a href="https://www.youtube.com/" target="_blank" rel="noopener noreferrer">
                <div class="sns-link">
                  <img src="<?php echo get_template_directory_uri(); ?>/img/icon-youtube.svg" alt="youtube">
                </div>
              </a>
            </li>
            <li>
              <a href="https://www.instagram.com" target="_blank" rel="noopener noreferrer">
                <div class="sns-link">
                  <img src="<?php echo get_template_directory_uri(); ?>/img/icon-instagram.svg" alt="instagram">
                </div>
              </a>
            </li>
          </ul>
        </div>

      </div>
    </footer>

  </div>
<?php wp_footer(); ?>
</body>
</html>