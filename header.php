<!DOCTYPE html>
<html lang="ja">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>きたむらミュージックスクール</title>
	<meta name="description" content="「音楽で生きる」を叶える ミュージックスクール「きたむらミュージックスクール」の公式ホームページです。">
	<link rel="icon" href="<?php echo get_template_directory_uri(); ?>/img/main-logo.svg" type="image/svg+xml">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css"/>
	<link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/css/style.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@100..900&display=swap" rel="stylesheet">
	<?php wp_head(); ?>
</head>

<body style="display: none;">
  <div id="container">

    <header class="header">
      <div class="l-header">
        <div class="l_inner p-header">
					<?php if (is_front_page() || is_search()) : ?>
            <h1 class="p-header__logo">
					<?php else : ?>
						<div class="p-header__logo">
					<?php endif; ?>
						<a href="<?php echo esc_url(home_url('/')); ?>" class="p-header__main-logo">
							<span class="p-header__main-logo-image">
								<img src="<?php echo get_template_directory_uri(); ?>/img/main-logo.svg" alt="きたむらミュージックスクールのロゴ">
							</span>
							<span class="p-header__main-logo-textarea">
								<span class="p-header__main-logo-name">きたむら</span>
								<span class="p-header__main-logo-school">ミュージックスクール</span>
							</span>
						</a>
					<?php if (is_front_page() || is_search()) : ?>
					  </h1>
					<?php else : ?>
						</div>
          <?php endif; ?>

          <!-- ヘッダーナビ -->
          <div class="p-header__right">
            <nav class="l-header__nav" aria-label="ヘッダーナビゲーション">
              <?php
              wp_nav_menu(
                array(
                  'menu_class'     => 'l-header__nav-ul',
                  'theme_location' => 'primary',
                  'container'      => false,
                )
              );
              ?>
            </nav>
  
            <!-- お問い合わせボタン -->
            <a href= "<?php echo esc_url(home_url('/contact/')); ?>"
              class="p-header__contact">
              お問い合わせ
            </a>

          </div>

        </div>

        <!-- ハンバーガーボタン -->
        <button class="hamburger" id="js-hamburger">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </div>
    </header>