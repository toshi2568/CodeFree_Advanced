  <?php get_header(); ?>
    <main>
      <div class="main">

        <!-- fv -->
        <section class="p-contact-form-fv">
          <div class="p-contact-form-fv__bg-image">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/contact-sp.jpg">
              <img src="<?php echo get_template_directory_uri(); ?>/img/contact.jpg" alt="PCとヘッドホンの画像">
            </picture>
          </div>
          <div class="p-contact-form-fv__contents">
            <h1>お問い合わせ</h1>
          </div>
        </section>

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <section id="p-contact-send" class="p-contact-send">
          <div class="l_inner">
            <div class="p-contact-send__text">
              <h2>お問い合わせいただきありがとうございました。<br>内容確認後、担当者よりメールにてご連絡いたします。</h2>
            </div>
            <!-- ホームへ戻るボタン -->
            <div class="c-home-button">
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホームへ戻る</a>
            </div>
          </div>
        </section>
    
      </div>
    </main>

  <?php get_footer(); ?>