<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php wp_title(' | ', true, 'right'); ?>ノリット・ジャポン株式会社 | 地方を広告する。ノリット・ジャポン株式会社のWebサイトです。</title>

    <!-- OGP -->
    <meta name="description" content="地方を広告する。ノリット・ジャポン株式会社のWebサイトです。">
    <meta name="keywords" content="秋田,情報,お知らせ">
    <meta property="og:title" content="<?php wp_title(' | ', true, 'right'); ?>ノリット・ジャポン株式会社 | 地方を広告する。ノリット・ジャポン株式会社のWebサイトです。">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.norit.jp/">
    <meta property="og:site_name" content="<?php wp_title(' | ', true, 'right'); ?>ノリット・ジャポン株式会社 | 地方を広告する。ノリット・ジャポン株式会社のWebサイトです。">
    <meta property="og:description" content="地方を広告する。ノリット・ジャポン株式会社のWebサイトです。" />

    <!-- メタ -->
    <meta property="og:image" content="<?php echo esc_url(get_theme_file_uri('asset/img/ogp.png')); ?>">
    <link rel="SHORTCUT ICON" href="<?php echo esc_url(get_theme_file_uri('asset/img/favicon.ico')); ?>">

    <!-- CSS -->
    <link rel="stylesheet" href="https://unpkg.com/ress/dist/ress.min.css">
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('asset/css/slick-theme.css')); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('asset/css/slick.css')); ?>">

    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('asset/css/style.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo esc_url(get_theme_file_uri('style.css')); ?>">

    <!-- Googleフォント -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">

    <!-- Googleアナリティクス -->

    <!-- インデックスしない -->
    <meta name="robots" content="noindex">

    <?php wp_head(); ?>

</head>

<body ontouchstart="" <?php body_class(); ?>>

    <header id="header">

        <div class="headerWrap">
            <div class="logo">
                <a href="<?php echo esc_url(home_url()); ?>">
                    <img width="120" class="white" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/logo_white.png')); ?>" alt="Norit Japon">
                    <img width="120" class="black" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/logo_black.png')); ?>" alt="Norit Japon">
                </a>
            </div>
            <div class="right">
                <nav class="headerNav">
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><span><span>About</span></span><span><span>ノリット・ジャポンについて</span></span></a></li>
                        <li><a href="<?php echo esc_url(home_url('/project/')); ?>"><span><span>Project</span></span><span><span>地域プロジェクト</span></span></a></li>
                        <li><a href="<?php echo esc_url(home_url('/news/')); ?>"><span><span>News</span></span><span><span>お知らせ</span></span></a></li>
                        <li><a href="<?php echo esc_url(home_url('/works/')); ?>"><span><span><span class="letter_creative">Creative </span>Works</span></span><span><span>事例紹介</span></span></a></li>
                        <li><a href="<?php echo esc_url(home_url('/recruit/')); ?>"><span><span>Recruit</span></span><span><span>採用情報</span></span></a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>"><span><span>Contact</span></span><span><span>お問い合わせ</span></span></a></li>
                    </ul>

                    <div class="search">

                        <h3>
                            <span><span class="en">Search</span></span>
                            <span><span class="ja">探したいワードを入力してください</span></span>
                        </h3>

                        <form method="get" action="<?php echo esc_url(home_url()); ?>">
                            <input type="text" placeholder="地方創生、フードサービス" name="s">
                            <button type="submit">検索</button>
                        </form>


                    </div>
                </nav>

                <div class="ham">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>

        <div class="mask"></div>

    </header>

    <!-- ローディング画面 -->
    <div id="loading">
        <div class="spinner"></div>
    </div>

    <!-- 画面右側の追従ボタン -->
    <section id="sticky">
        <ul>
            <li class="mail"><a href="<?php echo esc_url(home_url()); ?>/contact"><img width="40" src="<?php echo esc_url(get_theme_file_uri('asset/img/top/mv_contact.png')); ?>" alt="お問い合わせ"></a></li>
            <li class="search"><a href="" style="pointer-events: none;"><img width="40" src="<?php echo esc_url(get_theme_file_uri('asset/img/top/mv_search.png')); ?>" alt=""></a></li>
        </ul>
    </section>