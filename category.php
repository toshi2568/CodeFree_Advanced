<?php get_header(); ?>
    <main>
      <div class="main">

        <!-- fv -->
        <section class="p-blog-list-fv">
          <div class="p-blog-list-fv__bg-image">
            <picture>
              <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/plan-sp.jpg">
              <img src="<?php echo get_template_directory_uri(); ?>/img/blog_list.jpg" alt="ギターとキーボードの画像">
            </picture>
          </div>
          <div class="p-blog-list-fv__contents">
            <h1>ブログ</h1>
          </div>
        </section>

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- プログ一覧 -->
        <section class="p-blog-list__blog">
          <div class="l_inner">
            <div class="p-blog-list__blog-heading">
							<?php
							$term = get_queried_object();
							$term_name = isset($term->name) ? $term->name : 'カテゴリー名不明';
							?>
							<h2><?php echo esc_html($term_name); ?></h2>
            </div>
            <div class="p-blog-list__blog-items">
            
            <?php
            if (have_posts()):
              while (have_posts()):
                the_post();
            ?>

              <a href="<?php the_permalink(); ?>" class="p-blog-list__blog-item">
                <div class="p-blog-list__blog-item-image-area">
                  <div class="p-blog-list__blog-item-image">
                    <?php if (has_post_thumbnail()): ?>
                      <?php the_post_thumbnail(); ?>
                    <?php else: ?>
                      <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
                    <?php endif; ?>
                  </div>
                  <div class="p-blog-list__blog-item-label">
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'blog_cate');
                    if(!empty($terms) && !is_wp_error($terms)) {
                      echo esc_html($terms[0]->name);
                    }
                    ?>
                  </div>
                </div>
                <div class="p-blog-list__blog-item-textarea">
									<div class="p-blog-list__blog-item-title">
										<h3><?php echo wp_trim_words(get_the_title(), 26, '...'); ?></h3>
									</div>
								  <div class="p-blog-list__blog-item-date">
                    <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                  </div>
                  <div class="p-blog-list__blog-item-text">
										<p><?php echo wp_trim_words(get_the_content(), 120, '...'); ?></p>
									</div>
                </div>
              </a>

              
              <?php
              endwhile;
            endif;
            ?>

              <!-- ページネーション -->
              <div class="p-blog-list__blog-pagination">
                <?php wp_pagenavi(); ?>
              </div>

            </div>
          </div>
        </section>
				
        <?php get_template_part('template-parts/fix-area'); ?> 
      </div>
    </main>
  <?php get_footer(); ?>
  