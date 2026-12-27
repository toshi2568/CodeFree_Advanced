  <?php get_header(); ?>

    <main>
      <div class="main">

        <!-- パンくずリスト -->
        <?php get_template_part('template-parts/breadcrumbs'); ?>

        <!-- 検索結果表示 -->
        <div class="p-search-results__header">
          <div class="l_inner">
            <div class="p-search-results__header-inner">
							<p class="p-search-results__header-text">
								「<span><?php echo get_search_query(); ?></span>」の検索結果
							</p>
							<p class="p-search-results__header-count">
								<?php
								if (trim(get_search_query(false)) === '') {
									echo 0;
								} else {
									echo $wp_query->found_posts;
								}
								?>件
							</p>
            </div>
          </div>
        </div>

				<!-- 検索結果一覧 -->
				<section class="p-search-results__list">
          <div class="l_inner">
						<?php if (get_search_query() !== '') : ?>
							<?php
							if (have_posts()):
								$total_posts = $wp_query->found_posts;
							?>
							<div class="p-blog-list__contents">
							  <div class="p-search-results__items">
									<?php while (have_posts()) : the_post(); ?>
	
									<a href="<?php the_permalink(); ?>" class="p-search-results__item">
										<div class="p-search-results__item-image">
											<?php if (has_post_thumbnail()) : ?>
												<?php the_post_thumbnail(); ?>
                      <?php else : ?>
												<img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
											<?php endif; ?>
											<div class="p-search-results__item-label">
												<?php
												$terms = get_the_terms(get_the_ID(), 'blog_cate');
												if (!empty($terms) && !is_wp_error($terms)) {
													echo esc_html($terms[0]->name);
												}
												?>
											</div>
										</div>
										<div class="p-search-results__item-textarea">
											<div class="p-search-results__item-title">
												<h2><?php echo wp_trim_words(get_the_title(), 26, '...'); ?></h2>
											</div>
											<div class="p-search-results__item-date">
												<time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
											</div>
											<div class="p-search-results__item-text">
												<p><?php echo wp_trim_words(get_the_content(), 120, '...'); ?></p>
											</div>
										</div>
									</a>
                <?php
							  endwhile;
							  ?>
								</div>
						</div>

            <!-- ページネーション -->
						<div class="p-search-results__pagination">
							<?php wp_pagenavi(); ?>
						</div>
					  <?php else : ?>
							<div class="p-search-results__no-result">
								<p>検索されたキーワードにマッチする<br class="pc-none">記事はありませんでした。</p>
								<div class="c-home-button c-button">
									<a onclick="history.back()">戻る</a>	
								</div>
							</div>
						<?php endif; ?>
							<?php else: ?>
								<div class="p-search-results__no-result">
									<p>検索キーワードが未入力です</p>
									<div class="c-home-button c-button">
									  <a onclick="history.back()">戻る</a>	
								  </div>
								</div>
							<?php endif; ?>
					</div>
				</section>

				<!-- ページトップへ戻るボタン -->
				<?php get_template_part('template-parts/fix-area'); ?>

			</div>
		</main>

    <?php get_footer(); ?>