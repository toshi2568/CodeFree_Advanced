<?php
// -------------------------------------
// 最初の設定
// -------------------------------------
function custom_theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('automatic-feed-links');
  add_theme_support('post-thumbnails');
  add_theme_support(
    'html5',
    array(
      'search-form',
      'comment-form',
      'comment-list',
      'gallery',
      'caption',
      'style',
      'script'
    )
  );
  add_theme_support('wp-block-styles');
  add_theme_support('responsive-embeds');
}
add_action('after_setup_theme', 'custom_theme_setup');

// -----------------------------------
// ファイル読み込み
// -----------------------------------
function add_files()
{
  $now = date('YmdHis');

  // CSS登録
  wp_register_style('common-style', get_theme_file_uri('/css/style.css'), array(), $now);

  // 共通CSS
  wp_enqueue_style('slick-style', '//cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css', array(), NULL);
  wp_enqueue_style('common-style');

  // WordPress提供のjquery.jsを読み込まない
  wp_deregister_script('jquery');

  // jQueryの読み込み
  wp_enqueue_script(
    'jquery',
    'https://code.jquery.com/jquery-3.7.1.min.js',
     array(),
     NULL,
     false
  );

  // Slickの読み込み
  wp_enqueue_script(
    'slick-script',
    'https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js',
     array('jquery'),
     NULL,
     true
  );

  // Swiper本体の読み込み
  wp_enqueue_script(
    'swiper',
    'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
     array(),
     '12',
     true
  );

  // jsを読み込む
  wp_enqueue_script(
    'common-script',
     get_theme_file_uri('/js/main.js'),
     array('jquery', 'slick-script', 'swiper'),
     $now,
     true
  );
  
}
add_action('wp_enqueue_scripts', 'add_files');

function my_page_conditions($query)
{
  // 管理画面ではなく、メインクエリの場合にのみ実行
  if (!is_admin() && $query->is_main_query()) {
    // カスタム投稿タイプ'blog' または 'result' のアーカイブページの場合に表示件数を変更
    if (is_post_type_archive(['blog', 'result'])) {
      // 表示件数を指定
      $query->set('posts_per_page', 10);
    }
  }
}
add_action('pre_get_posts', 'my_page_conditions');

// カテゴリー別アーカイブでブログ記事を取得する
function custom_category_query($query) {
  if (!is_admin() && $query->is_main_query() && $query->is_category()) {
    $query->set('post_type', 'blog'); // カテゴリーアーカイブで表示する投稿タイプを指定
      $query->set('posts_per_page', 10);
  }
}
add_action('pre_get_posts', 'custom_category_query');

// Snow　Monkey　Formsの必須項目のエラーメッセージの変更
add_filter('snow_monkey_forms/validator/error_message',
  function($error_message, $validation_name) {
    if ($validation_name === 'required') {
      return '必須項目に入力して下さい';
    }
    return $error_message;
  },
  10,
  2
  );