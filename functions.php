<?php

/* ---------------------------------------------
404ページの場合にインデックスしない
--------------------------------------------- */
function add_noindex_to_404()
{
  if (is_404()) {
    echo '<meta name="robots" content="noindex, follow">';
  }
}
add_action('wp_head', 'add_noindex_to_404');


/* ---------------------------------------------
管理画面の編集
--------------------------------------------- */

// サムネイルの投稿
add_theme_support('post-thumbnails');

// メニュー「メディア」→「画像・ファイル」
function change_menu_label()
{
  global $menu, $submenu;
  $menu[10][0] = '画像・ファイル';
  $submenu['upload.php'][5][0] = '画像・ファイル一覧';
  $submenu['upload.php'][10][0] = '画像・ファイルを追加';

  // メニュー「投稿」→「ニュース」
  $menu[5][0] = 'ニュース';
}

add_action('admin_menu', 'change_menu_label');



/* ---------------------------------------------
投稿アーカイブページの作成（必須）
--------------------------------------------- */

function post_has_archive($args, $post_type)
{
  if ('post' == $post_type) {
    $args['rewrite'] = true;
    $args['has_archive'] = 'news'; //URLとして使いたい文字列
  }
  return $args;
}
add_filter('register_post_type_args', 'post_has_archive', 10, 2);



/* ---------------------------------------------
アイキャッチの推奨サイズ
--------------------------------------------- */

add_filter( 'register_post_type_args', function ( $args, $post_type ) {
  switch ( $post_type ) {
      // case 'post':
      case 'works':
          $args['labels']['set_featured_image']    = __('サムネイル画像を設定');
          $args['labels']['remove_featured_image'] = __('サムネイル画像を削除');
          break;
  }
  return $args;
}, 10, 2 );


/* ---------------------------------------------
投稿の表示上限を外す
--------------------------------------------- */
function my_custom_query_vars($query)
{
  // アーカイブページ
  if (!is_admin() && $query->is_main_query() && (is_archive())) {
    $query->set('posts_per_page', -1); // -1にすることで制限を解除
  }
}
add_action('pre_get_posts', 'my_custom_query_vars');




/* ---------------------------------------------
固定ページだけ自動整形を無効化 勝手に<p>や<br>防止
--------------------------------------------- */
function wpautop_disable_ispage()
{
  // 固定ページだけ自動整形を無効化
  if (is_page()) {
    // タイトルの自動整形を無効化
    remove_filter('the_title', 'wpautop');
    // 本文エリアの自動整形を無効化
    remove_filter('the_content', 'wpautop');
  }
}
add_action('wp', 'wpautop_disable_ispage');




/* --------------------------------------------------------
プレビュー用URLを48時間→30日間有効にする
-------------------------------------------------------- */

add_filter( 'ppp_nonce_life', 'my_nonce_life' );
function my_nonce_life() {
    return 60 * 60 * 24 * 1000;
}



/* --------------------------------------------------------
single / archive / categoryをフォルダにまとめる
-------------------------------------------------------- */

add_filter('template_include', function($template) {
  // 固定ページの場合
  if (is_page()) {
      global $post;
      // 固定ページテンプレートが設定されている場合、優先的に使用
      $page_template = get_page_template_slug();
      if ($page_template) {
          return locate_template($page_template);
      }
      // 固定ページ用テンプレートがあれば使用
      if ($post && isset($post->post_name)) {
          $default_page_template = locate_template("pages/page-{$post->post_name}.php");
          if ($default_page_template) {
              return $default_page_template;
          }
      }
      // デフォルトの page.php があれば使用
      $default_page = locate_template('pages/page.php');
      if ($default_page) {
          return $default_page;
      }
  }

  // 投稿タイプ (single)
  if (is_singular()) {
      $post_type = get_post_type();
      $custom_template = locate_template("single/single-{$post_type}.php");
      if ($custom_template) {
          return $custom_template;
      }
      $default_template = locate_template('single/single.php');
      if ($default_template) {
          return $default_template;
      }
  }

  // 投稿タイプアーカイブ
  if (is_post_type_archive()) {
      $post_type = get_query_var('post_type');
      $custom_template = locate_template("archive/archive-{$post_type}.php");
      if ($custom_template) {
          return $custom_template;
      }
      $default_template = locate_template('archive/archive.php');
      if ($default_template) {
          return $default_template;
      }
  }

  // カテゴリーアーカイブ
  if (is_category()) {
      $category = get_queried_object();
      $custom_template = locate_template("category/category-{$category->slug}.php");
      if ($custom_template) {
          return $custom_template;
      }
      $default_template = locate_template('category/category.php');
      if ($default_template) {
          return $default_template;
      }
  }

  return $template; // それ以外はデフォルトのテンプレートを使用
});


/* --------------------------------------------------------
アドミンバー消す
-------------------------------------------------------- */

if (!current_user_can('norit')) {
  add_filter('show_admin_bar', '__return_false');
}





/* --------------------------------------------------------
投稿アーカイブページの名前を「投稿」→「News」にする
-------------------------------------------------------- */

function change_post_labels() {
    global $wp_post_types;

    if (isset($wp_post_types['post'])) {
        $wp_post_types['post']->labels->name = 'News';
        $wp_post_types['post']->labels->singular_name = 'News';
        $wp_post_types['post']->labels->menu_name = 'News';
        $wp_post_types['post']->labels->name_admin_bar = 'News';
    }
}
add_action('init', 'change_post_labels');


/* --------------------------------------------------------
エディター用CSSの追加
-------------------------------------------------------- */
function add_editor_style_custom() {
    // エディタースタイルのサポートを有効化
    add_theme_support('editor-styles');
    // エディター用のCSSファイルを追加
    add_editor_style('editor-style.css');
}
add_action('after_setup_theme', 'add_editor_style_custom');


/* --------------------------------------------------------
投稿タイプごとのエディタースタイル設定
-------------------------------------------------------- */
function custom_editor_styles() {
    global $post_type;
    
    // 投稿タイプに応じてエディタースタイルを変更
    if ($post_type === 'post') {
        // ニュース投稿用
        add_editor_style('editor-style.css');
    } elseif ($post_type === 'recruit') {
        // リクルート投稿用
        add_editor_style('editor-style.css');
    }
}
add_action('admin_init', 'custom_editor_styles');


/* --------------------------------------------------------
エディター画面でのフォント読み込み
-------------------------------------------------------- */
function add_editor_fonts() {
    echo '<style>
        @font-face {
            font-family: "A-OTF-GothicBBBPro-Medium";
            src: url("' . get_template_directory_uri() . '/asset/fonts/A-OTF-GothicBBBPro-Medium.otf") format("opentype");
        }
        @font-face {
            font-family: "A-OTF-MidashiGoPro-MB31";
            src: url("' . get_template_directory_uri() . '/asset/fonts/A-OTF-MidashiGoPro-MB31.otf") format("opentype");
        }
    </style>';
}
add_action('admin_head', 'add_editor_fonts');


/* --------------------------------------------------------
エディタースタイルの強制読み込み
-------------------------------------------------------- */
function force_editor_styles() {
    // エディター画面でのみ実行
    if (is_admin() && isset($_GET['post']) && get_post_type($_GET['post']) === 'post') {
        add_editor_style('editor-style.css');
    }
    if (is_admin() && isset($_GET['post']) && get_post_type($_GET['post']) === 'recruit') {
        add_editor_style('editor-style.css');
    }
}
add_action('admin_enqueue_scripts', 'force_editor_styles');