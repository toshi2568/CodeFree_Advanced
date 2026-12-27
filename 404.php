  <?php get_header(); ?>

    <main>
      <div class="main">

        <!-- fv -->
        <section class="p-404__fv">
          <div class="p-404__fv-bg-image">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/404-sp.jpg">
              <img src="<?php echo get_template_directory_uri(); ?>/img/404.jpg" alt="レコード盤">
            </picture>
          </div>
          <div class="p-404__fv-contents">
            <h1>404 not found</h1>
          </div>
        </section>

        <section id="p-404" class="p-404">
          <div class="l_inner">
            <div class="p-404__text">
              <h2>申し訳ございませんが、お探しのページが見つかりませんでした。<br>お探しのページは一時的に表示ができない状態にあるか、移動または削除された可能性があります。</h2>
            </div>
            <!-- ホームへ戻るボタン -->
            <div class="c-home-button">
              <a href=<?php echo esc_url( home_url( '/' ) ); ?>">ホームへ戻る</a>
            </div>
          </div>
        </section>
      </div>
    </main>

    <?php get_footer(); ?>