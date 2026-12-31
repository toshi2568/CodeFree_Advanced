    <?php get_header(); ?>
    <main>
      <div class="main">

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- ブログ詳細 -->
        <?php
        if (have_posts()):
          while (have_posts()):
            the_post();
        ?>
        <section class="p-blog-detail">
          <div class="l_inner">
            <div class="p-blog-detail-contents">
              <!-- 左側：ブログ本文 -->
              <article class="p-blog-detail__main">
                <div class="p-blog-detail__main-image">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('large'); ?>
                  <?php else : ?>
                    <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
                  <?php endif; ?>

                  <div class="p-blog-detail__main-label">
                    <?php
                    $terms = get_the_terms(get_the_ID(), 'blog_cate');

                    if(!empty($terms) && !is_wp_error($terms)) {
                      echo esc_html($terms[0]->name);
                    }
                    ?>

                  </div>
                </div>
                
                <div class="p-blog-detail__main-title">
                  <h1><?php the_title(); ?></h1>
                </div>

                <div class="p-blog-detail__main-date">
                  <time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
                </div>
                <div class="p-blog-detail__main-sns-bar">
                  <a href="<?php echo esc_url('https://www.facebook.com/sharer.php?u=' . $url); ?>" class="p-blog-detail__main-sns-facebook">
                    <picture>
                      <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/facebook-sp.svg">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/facebook.svg" alt="facebook">
                    </picture>  
                  </a>
                  <a href="<?php echo esc_url('https://x.com/share?url=' . $url . '&text=' . $title); ?>" class="p-blog-detail__main-sns-twitter">
                    <picture>
                      <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/twitter-sp.svg">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/twitter.svg" alt="twitter">
                    </picture>  
                  </a>
                  <a href="<?php echo esc_url('http://b.hatena.ne.jp/add?mode=confirm&url=' . $url . '&title=' . $title); ?>" class="p-blog-detail__main-sns-hatena">
                    <picture>
                      <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/hatena-sp.svg">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/hatena.svg" alt="hatena">
                    </picture>  
                  </a>
                  <a href="<?php echo esc_url('https://social-plugins.line.me/lineit/share?url=' . $url); ?>" class="p-blog-detail__main-sns-line">
                    <picture>
                      <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/line-sp.svg">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/line.svg" alt="line">
                    </picture>  
                  </a>
                  <a href="<?php echo esc_url('https://getpocket.com/edit?url=' . $url . '&title=' . $title); ?>" class="p-blog-detail__main-sns-pocket">
                    <picture>
                      <source media="(max-width: 767px)" srcset="<?php echo get_template_directory_uri(); ?>/img/pocket-sp.svg">
                      <img src="<?php echo get_template_directory_uri(); ?>/img/pocket.svg" alt="pocket">
                    </picture>  
                  </a>
                </div>

                <div class="p-blog-detail__contents">

                  <div class="p-blog-detail__body">
                    <?php the_content(); ?>
                  </div>

                  <?php get_template_part('template-parts/single-pagination'); ?> 
                </div>
                
                <?php get_template_part('template-parts/related-articles'); ?>

              </article>

              <?php get_sidebar(); ?>
              
            </div>
          </div>
        </section>

        <?php
          endwhile;
        endif;
        ?>

        <?php get_template_part('template-parts/fix-area'); ?>
      </div>
    </main>

    <?php get_footer(); ?>