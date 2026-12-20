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

        <section id="p-contact-form" class="p-contact-form">
          <div class="l_inner">
            <div class="p-contact-form__text">
              <h2>当校に関するご質問・ご相談・資料請求は下記のフォームからお気軽にお問い合わせください。<br>通常３営業日以内にメールにてご連絡させていただきます。</h2>
            </div>
            <div class="p-contact-form__contents">
              <?php
              if (have_posts()):
                while (have_posts()):
                  the_post();
                  the_content();
                endwhile;
              endif;
              ?>
            </div>
          </div>
        </section>
        
        <!-- ページトップへ戻るボタン -->
        <?php get_template_part('template-parts/fix-area'); ?>
      </div>
    </main>

    <?php get_footer(); ?>

