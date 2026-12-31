<?php
$prev_post = get_previous_post();
$next_post = get_next_post();
$add_class_result = '';

if (is_singular('result')) {
  $add_class_result = 'c-single-pagination--result';
}
?>

<div class="p-blog-detail__main-pager <?php echo $add_class_result; ?>">

	<?php if (!empty($prev_post)): ?>
		<a href="<?php echo get_permalink($prev_post->ID); ?>" class="p-blog-detail__main-pager-item">
			<div class="p-blog-detail__main-pager-head-left">
				<span>◀︎</span>
				<span>前の記事</span>
			</div>
			<div class="p-blog-detail__main-paper-body">
				<div class="p-blog-detail__main-pager-image">
					<?php if (has_post_thumbnail($prev_post->ID)): ?>
						<?php echo get_the_post_thumbnail($prev_post->ID); ?>
					<?php else: ?>
						<img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
					<?php endif; ?>
				</div>
				<div class="p-blog-detail__main-pager-text">
					<p><?php echo wp_trim_words($prev_post->post_title, 25, '...'); ?></p>
				</div>
			</div>
		</a>
  <?php endif; ?>

  <?php if (!empty($next_post)): ?>
    <a href="<?php echo get_permalink($next_post->ID); ?>" class="p-blog-detail__main-pager-item">
      <div class="p-blog-detail__main-pager-head-right">
        <span>次の記事</span>
        <span>▶︎</span>
      </div>
      <div class="p-blog-detail__main-paper-body">
        <div class="p-blog-detail__main-pager-image">
          <?php if (has_post_thumbnail($next_post->ID)): ?>
            <?php echo get_the_post_thumbnail($next_post->ID); ?>
          <?php else: ?>
            <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.png" alt="No image">
          <?php endif; ?>
        </div>
        <div class="p-blog-detail__main-pager-text">
          <p><?php echo wp_trim_words($next_post->post_title, 25, '...'); ?></p>
        </div>
      </div>
    </a>
  <?php endif; ?>
    
</div>