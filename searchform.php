<form action="<?php echo esc_url(home_url('/')); ?>" class="p-blog-detail__sidebar-search-form" method="get">
	<input type="search" class="p-blog-detail__sidebar-search-input" name="s" placeholder="検索ワード">
	<button type="submit" class="p-blog-detail__sidebar-search-button" aria-label="検索">
		<span class="p-blog-detail__sidebar-search-button-icon">
			<img src="<?php echo get_template_directory_uri(); ?>/img/icon-search.svg" alt="虫眼鏡">
		</span>
	</button>
</form>
