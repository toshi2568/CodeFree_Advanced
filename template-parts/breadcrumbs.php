<div class="c-breadcrumb">
  <div class="l_inner">
	  <?php if (is_search()) : ?>
			<a href="<?php echo esc_url(home_url('/')); ?>">ホーム　</a>
			<span> &gt; </span>
			<span>　検索</span>
    <?php elseif (function_exists('bcn_display')) : ?>
		  <?php bcn_display(); ?>
		<?php endif; ?>
  </div>
</div>