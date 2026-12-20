<!-- ページトップへ戻るボタン -->
	<div class="p-fixed-buttons">
		<a href="#top" class="p-fixed-buttons__top">
			<img src="<?php echo get_template_directory_uri(); ?>/img/top-button.svg" alt="ページトップへ戻るボタン">
		</a>
		<?php if ( !is_page('contact') ) : ?>
			<a href="<?php echo esc_url(home_url('contact')); ?>" class="c-contact-btn">
				お問い合わせ
			</a>
		<?php endif; ?>
	</div>