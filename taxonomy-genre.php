<?php get_header(); ?>
    <main>
      <div class="main">

        <!-- fv -->
        <section class="p-result-list-fv">
          <div class="p-result-list-fv__bg-image">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/result-fv-sp.jpg">
              <img src="<?php echo get_template_directory_uri(); ?>/img/result-fv.jpg" alt="ピアノを弾く手元">
            </picture>
          </div>
          <div class="p-result-list-fv__contents">
            <h1>卒業実績</h1>
          </div>
        </section>

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- 卒業実績一覧 -->
        <section class="p-result-list">
          <div class="l_inner">
            <div class="p-result-list__heading">
              <?php
              $term = get_queried_object();
              $term_name = isset($term->name) ? $term->name : 'カテゴリー名不明';
              ?>
              <h2><?php echo esc_html($term_name); ?></h2>
            </div>
            <div class="p-result-list__items">
              <?php
              if (have_posts()):
                while (have_posts()):
                  the_post();
              ?>

              <a href="<?php the_permalink(); ?>" class="p-result-list__item">
                <div class="p-result-list__item-image-area">
                  <div class="p-result-list__item-image">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail(); ?>
                    <?php else: ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
                    <?php endif; ?>
                  <div class="p-result-list__item-label">
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'genre');
                    if(!empty($terms) && !is_wp_error($terms)) {
                      echo esc_html($terms[0]->name);
                    }
                    ?>
                  </div>
                </div>
                <div class="p-result-list__item-textarea"></div>
                  <div class="p-result-list__item-title">
                    <h3><?php echo wp_trim_words(get_the_title(), 32, '...'); ?></h3>
                  </div>
                  <div class="p-result-list__item-date">
                    <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                  </div>
                </div>
              </a> 
              <?php
                endwhile;
              endif;
              ?>
            </div>

            <!-- ページネーション -->
            <div class="p-blog-list__blog-pagination">
              <?php wp_pagenavi(); ?>
            </div>

          </div>
        </section>

        <!-- ページトップへ戻るボタン -->
        <?php get_template_part('template-parts/fix-area'); ?> 
      </div>
    </main>

  <?php get_footer(); ?>