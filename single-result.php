  <?php get_header(); ?>

    <main>
      <div class="main">

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- 卒業実績詳細 -->
        <?php
        if (have_posts()):
          while (have_posts()):
            the_post();
        ?>
        <section class="p-result-details">
          <div class="l_inner">

            <div class="p-result-details__main">
              <div class="p-result-details__main-image-area">
                <div class="p-result-details__main-image">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                  <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
                  <?php endif; ?>
                </div>
                <div class="p-result-details__main-label">
                  <?php
                  $terms = get_the_terms(get_the_ID(), 'genre');
                  if(!empty($terms) && !is_wp_error($terms)) {
                    echo esc_html($terms[0]->name);
                  }
                  ?>
                </div>
							</div>
              <div class="p-result-details__main-textarea">
                <div class="p-result-details__main-title">
                  <h1><?php the_title(); ?></h1>
                </div>
                <div class="p-result-details__main-date">
                  <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                </div>
              </div>
              <div class="p-result-details__main-detail">
                <div class="p-result-details__main-table">
                  <table>
                    <tr>
                      <th>名前</th>
                      <td><?php the_field('name'); ?></td>
                    </tr>
                    <tr>
                      <th>職業</th>
                      <td><?php the_field('job'); ?></td>
                    </tr>
                    <tr>
                      <th>ジャンル</th>
                      <td>
                        <?php
                        $terms = get_the_terms(get_the_ID(), 'genre');
                        echo $terms[0]->name;
                        ?>
                      </td>
                    </tr>
                    <tr>
                      <th>実績</th>
                      <td><?php the_field('achievements'); ?></td>
                    </tr>
                    <tr>
                      <th>SNS</th>
                      <td><?php the_field('sns'); ?></td>
                    </tr>
                  </table>
                  
                </div>
                <div class="p-result-details__main-text">
                  <?php the_content(); ?>
                </div>
              </div>
            </div>
            
            <!-- ページネーション -->
            <?php get_template_part('template-parts/single-pagination'); ?>

            <!-- 関連記事 -->
						<?php get_template_part('template-parts/related-articles'); ?>

          </div>
        </section>
				<?php
          endwhile;
        endif;
        ?>
        
        <!-- ページトップへ戻るボタン -->
        <?php get_template_part('template-parts/fix-area'); ?>

				<!-- ページトップへ戻るボタン -->
        <?php get_template_part('template-parts/fix-area'); ?>
      </div>
    </main>

    <?php get_footer(); ?>

  </div>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<script src="./js/main.js"></script>
</body>
</html>
            