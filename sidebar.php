<!-- 右側：バナー・検索・おすすめ記事 -->
	<aside class="p-blog-detail__sidebar">
	  <div class="p-blog-detail__sidebar-banner">
			<div class="p-blog-detail__sidebar-banner-head">
				<p>無料メールマガジン</p>
			</div>
			<div class="p-blog-detail__sidebar-banner-body">
				<a href="" class="p-blog-detail__sidebar-banner-box">
					<p>バナー広告</p>
				</a>
			</div>
		</div>

		<div class="p-blog-detail__sidebar-search">
			<div class="p-blog-detail__sidebar-search-head">
				<p>ブログ内を検索</p>
			</div>
			<div class="p-blog-detail__sidebar-search-body">
				<form action="search.html" class="p-blog-detail__sidebar-search-form" method="get">
					<input type="search" class="p-blog-detail__sidebar-search-input" name="search" placeholder="">
					<button type="submit" class="p-blog-detail__sidebar-search-button" aria-label="検索">
						<span class="p-blog-detail__sidebar-search-button-icon">
							<img src="<?php echo get_template_directory_uri(); ?>/img/icon-search.svg" alt="虫眼鏡">
						</span>
					</button>
				</form>
			</div>
		</div>

		<div class="p-blog-detail__sidebar-recommended">
			<div class="p-blog-detail__sidebar-recommended-head">
				<p>おすすめの記事</p>
			</div>

			<div class="p-blog-detail__sidebar-recommend-items">
				<?php
				$args = array(
					'post_type' => 'blog',
					'posts_per_page' => 3,
					'taxonomy' => 'blog_recommend',
					'term' => 'recommend',
					'orderby' => 'date',
					'order' => 'DESC',
				);
				$the_query = new WP_Query($args);
				if ($the_query->have_posts()):
					while ($the_query->have_posts()): $the_query->the_post();
				?>
				    <a href="<?php the_permalink(); ?>" class="p-blog-detail__sidebar-recommend-item">
							<div class="p-blog-detail__sidebar-recommend-image">
								<?php if (has_post_thumbnail()): ?>
									<?php the_post_thumbnail(); ?>
								<?php else: ?>
									<img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
								<?php endif; ?>
							</div>
				      <div class="p-blog-detail__sidebar-recommend-text">
				        <p><?php echo wp_trim_words(get_the_title(), 15, '...'); ?></p>
				      </div>
						</a>
				<?php
					endwhile;
					wp_reset_postdata();
				endif;
				?>
			</div>
		</div>			
                
		<div class="p-blog-detail__sidebar-category">
			<div class="p-blog-detail__sidebar-category-head">
				<p>カテゴリー</p>
			</div>
			<div class="p-blog-detail__sidebar-category-list">
				<ul>
					<?php
					$terms = get_terms([
						'taxonomy' => 'blog_cate',
						'hide_empty' => true,
					]);
					if (!is_wp_error($terms) && !empty($terms)) :
						foreach ($terms as $term):
							$term_link = get_term_link($term->term_id);
					?>
					    <li>
						    <a href="<?php echo esc_url($term_link); ?>" class="p-blog-detail__sidebar-category-item">
							    <?php echo esc_html($term->name); ?>
						    </a>
					    </li>
					<?php 
				    endforeach;
				  endif;
					?>
				</ul>
			</div>
		</div>   
			
	</aside>