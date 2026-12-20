
<?php
$post_type = get_post_type(); // 投稿タイプを取得
$post_id = get_the_ID(); // 投稿IDを取得

$add_class_result = '';

if (is_singular('result')) {
	$add_class_result = 'c-related-articles--result';
}

// 投稿タイプに応じて使うタクソノミーを定義（必要に応じて追加可能）
$taxonomy_map = [
  'blog' => 'blog_cate',
	'result' => 'genre',
];

// 投稿タイプに対応するタクソノミーが定義されているか確認
if (!isset($taxonomy_map[$post_type])) {
	return; // 定義されていない場合は処理を終了
}

$taxonomy = $taxonomy_map[$post_type];
$terms = get_the_terms($post_id, $taxonomy); // 投稿のタームを取得

if (!empty($terms)):

	// 取得したタームのIDだけを配列に取り出す
	$term_ids = wp_list_pluck($terms, 'term_id');

	// 関連記事のクエリ作成
	$args = [
		'posts_per_page' => 3,
		'post_type' => $post_type,
		'post__not_in' => [$post_id], // 現在の投稿を除外
		'orderby' => 'date',
		'order' => 'DESC',
		'tax_query' => [
			[
					'taxonomy' => $taxonomy,
					'field' => 'term_id',
					'terms' => $term_ids,
			],
		],
	];

	$the_query = new WP_Query($args);

	// 関連記事が存在する場合のみ処理
	if ($the_query->have_posts()):
?>

		<div class="p-blog-detail__main-related <?php echo esc_attr($add_class_result); ?>">
			<div class="p-blog-detail__main-related-head">
				<h2>関連記事</h2>
			</div>
			
			<div class="p-blog-detail__main-related-items">
				<?php while ($the_query->have_posts()): $the_query->the_post(); ?>
					<?php
					// 投稿の最初のタームの名前を取得
					$post_terms = get_the_terms(get_the_ID(), $taxonomy);
					$term_name = (!empty($post_terms)) ? $post_terms[0]->name : '';
					?>
					<a href="<?php the_permalink(); ?>" class="p-blog-detail__main-related-item">
						<div class="p-blog-detail__main-related-image-area">
							<div class="p-blog-detail__main-related-image">
								<?php if (has_post_thumbnail()): ?>
									<?php the_post_thumbnail(); ?>
								<?php else: ?>
									<img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
								<?php endif; ?>
							</div>
							<div class="p-blog-detail__main-related-label">
								<p><?php echo esc_html($term_name); ?></p>
							</div>
						</div>
						<div class="p-blog-detail__main-related-textarea">
							<div class="p-blog-detail__main-related-title">
								<h3><?php echo wp_trim_words(get_the_title(), 32, '...') ?></h3>
							</div>
							<div class="p-blog-detail__main-related-date">
								<time datetime="<?php the_time('Y-m-d'); ?>"><?php the_time('Y.m.d'); ?></time>
							</div>
						</div>
					</a>
				<?php endwhile;
				wp_reset_postdata(); ?>
			</div>
		</div>
<?php
	endif;
endif;
?> 