<?php
function custom_breadcrumb()
{
    echo '<ul class="bread">';

    // ホームリンク
    echo '<li><a href="' . esc_url(home_url()) . '"><img src="' . esc_url(get_theme_file_uri('asset/img/common/home.png')) . '" alt="Home"></a></li>';

    // 固定ページの場合
    if (is_page()) {
        // 現在のページ
        echo '<li> > <span>' . esc_html(get_the_title()) . '</span></li>';
    }

    // カテゴリーページの場合
    else if (is_category()) {
        echo '<li> > <a href="' . esc_url(home_url('/news/')) . '">News</a></li>';

        $current_category = get_queried_object(); // 現在のカテゴリオブジェクト取得
        $ancestors = get_ancestors($current_category->term_id, 'category'); // 親カテゴリ取得

        // 親カテゴリを表示
        if (!empty($ancestors)) {
            $ancestors = array_reverse($ancestors); // 階層順に並び替え
            foreach ($ancestors as $ancestor) {
                $ancestor_obj = get_category($ancestor);
                echo '<li> > <a href="' . esc_url(get_category_link($ancestor_obj->term_id)) . '">' . esc_html($ancestor_obj->name) . '</a></li>';
            }
        }

        // 現在のカテゴリ
        echo '<li> > <span>' . esc_html($current_category->name) . '</span></li>';
    }

    // タグページの場合
    else if (is_tag()) {
        $current_tag = get_queried_object(); // 現在のタグオブジェクト取得
        echo '<li> > <span>#' . esc_html($current_tag->name) . '</span></li>';
    }

    // アーカイブページの場合
    else if (is_archive()) {
        $post_type = get_post_type();

        // カスタム投稿タイプ「project」
        if ($post_type === 'project') {
            echo '<li> > <span>Project</span></li>';
        }
        // カスタム投稿タイプ「recruit」
        else if ($post_type === 'recruit') {
            echo '<li> > <span>Recruit</span></li>';
        }
        // カスタム投稿タイプ「works」
        else if ($post_type === 'works') {
            echo '<li> > <span>Works</span></li>';
        }
        // その他の場合
        else {
            echo '<li> > <span>News</span></li>';
        }
    }

    // 詳細ページの場合（カスタム投稿タイプ含む）
    else if (is_singular()) {
        $post_type = get_post_type(); // 現在の投稿タイプを取得

        // カスタム投稿タイプ「project」
        if ($post_type === 'project') {
            echo '<li> > <a href="' . esc_url(home_url('/project/')) . '">Project</a></li>';
            // 記事タイトルを表示
            echo '<li> > <span>' . esc_html(get_the_title()) . '</span></li>';
        }
        // カスタム投稿タイプ「recruit」
        else if ($post_type === 'recruit') {
            echo '<li> > <a href="' . esc_url(home_url('/recruit/')) . '">Recruit</a></li>';
            // 記事タイトルを表示
            echo '<li> > <span>' . esc_html(get_the_title()) . '</span></li>';
        }
        // カスタム投稿タイプ「works」
        else if ($post_type === 'works') {
            echo '<li> > <a href="' . esc_url(home_url('/works/')) . '">Works</a></li>';
            // 記事タイトルを表示
            echo '<li> > <span>' . esc_html(get_the_title()) . '</span></li>';
        }
        // 他のカスタム投稿タイプにも対応
        else {
            echo '<li> > <a href="' . esc_url(home_url('/news/')) . '">News</a></li>';
            // 記事タイトルを表示
            echo '<li> > <span>' . esc_html(get_the_title()) . '</span></li>';
        }
    }

    // 検索結果ページの場合
    else if (is_search()) {
        echo '<li> > <span>検索結果: ' . esc_html(get_search_query()) . '</span></li>';
    }

    echo '</ul>';
}

custom_breadcrumb();
