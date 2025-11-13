<?php get_header(); ?>

<main id="topPage">
    <section id="mv">
        <ul class="projects">
            <?php
            // project投稿から最新3件を取得
            $project_args = array(
                'post_type'      => 'project',
                'posts_per_page' => 3,
                'orderby'        => 'date',
                'order'          => 'ASC'
            );
            $project_query = new WP_Query($project_args);
            ?>

            <?php if ($project_query->have_posts()) : ?>
                <?php while ($project_query->have_posts()) : $project_query->the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <div class="image">
                                <div class="scale">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('full'); ?>
                                    <?php else : ?>
                                        <img src="<?php echo esc_url(get_theme_file_uri('asset/img/common/no_image.png')); ?>" alt="<?php the_title(); ?>">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="mask"></span>
                            <h2 class="mv_title">
                                <p class="cat">Project</p>
                                <p class="title"><?php the_title(); ?></p>
                            </h2>
                        </a>
                    </li>
                <?php endwhile; ?>
            <?php else : ?>
                <!-- project投稿がない場合のフォールバック -->
                <li>
                    <a href="">
                        <div class="image">
                            <div class="scale"><img src="<?php echo esc_url(get_theme_file_uri('asset/img/top/mv01.png')); ?>" alt=""></div>
                        </div>
                        <span class="mask"></span>
                        <h2 class="mv_title">
                            <p class="cat">Project</p>
                            <p class="title">
                                縁が輪になる、大湯のえんがわ。
                                <br>道の駅おおゆと歩む地域商社事業
                            </p>
                        </h2>
                    </a>
                </li>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </ul>




        <ul class="topics wrap">
            <?php
            // 最新の3件の投稿を取得
            $args = array(
                'post_type'      => 'post',   // 通常の投稿
                'posts_per_page' => 3,        // 取得する投稿数
                'orderby'        => 'date',   // 日付順
                'order'          => 'DESC'    // 新しい順
            );
            $recent_posts = new WP_Query($args);
            ?>

            <?php if ($recent_posts->have_posts()) : ?>
                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>


                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <p class="cat">
                                <?php
                                $categories = get_the_category();
                                if ($categories) {
                                    foreach ($categories as $category) {
                                        echo $category->name . ' ';
                                    }
                                }
                                ?>
                            </p>
                            <p class="date"><?php echo get_the_date('Y.m.d'); ?></p>
                            <p class="title"><?php the_title(); ?></p>
                        </a>
                    </li>


                <?php endwhile; ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
        </ul>









    </section>





    <section id="project">
        <div class="wrap">
            <h2 class="secTitle">
                <p class="title">
                    <span class="big">What We Do</span>
                    <span class="small">PROJECT REVIEW</span>
                </p>
                <p class="ja">ノリット・ジャポンが現在取り組む地域プロジェクトをご紹介します</p>
            </h2>





            <ul class="list">
                <?php
                // カスタム投稿「project」を最大6件取得
                $args = array(
                    'post_type'      => 'project',    // カスタム投稿タイプ「project」
                    'posts_per_page' => 6,            // 最大6件の投稿を取得
                    'orderby'        => 'date',       // 日付順
                    'order'          => 'DESC'        // 新しい順
                );
                $project_query = new WP_Query($args);

                // 投稿がある場合、リストを表示
                if ($project_query->have_posts()) :
                    while ($project_query->have_posts()) : $project_query->the_post();
                ?>
                        <li>
                            <a href="<?php the_permalink(); ?>">
                                <div class="image" style="background-image: url(<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>);"></div>
                                <p class="title"><?php the_title(); ?></p>



                                <p class="tag">
                                    <?php
                                    // タグの取得
                                    $tags = get_the_terms(get_the_ID(), 'post_tag');  // 'post_tag' でデフォルトのタグを取得
                                    if ($tags && !is_wp_error($tags)) :
                                        foreach ($tags as $tag) :
                                            $tag_link = get_term_link($tag);  // タグのリンクを取得
                                            // タグ名をリンク付きで表示
                                            echo '<a href="' . esc_url($tag_link) . '" class="tag-link">#' . esc_html($tag->name) . '</a>';
                                        endforeach;
                                    endif;
                                    ?>
                                </p>


                            </a>
                        </li>
                <?php
                    endwhile;
                else :
                    echo '<li>No projects found.</li>';  // 投稿が無い場合の表示
                endif;
                wp_reset_postdata();  // 投稿データをリセット
                ?>
            </ul>







            <a class="btn square" href="<?php echo esc_url(home_url('/project/')); ?>">プロジェクト一覧へ</a>
        </div>
    </section>



    <section id="about">

        <div class="bg"></div>
        <div class="img"></div>

        <div class="about">
            <h3>About Us</h3>
            <p class="text">
                ノリット・ジャポンは、
                <br>地方の資源を最大化する
                <br>企画・開発を行う
                <br>クリエイティブカンパニーです。
            </p>
            <div class="link">
                <a class="btn circle" href="<?php echo esc_url(home_url('/about/')); ?>"></a>
                <a href="<?php echo esc_url(home_url('/about/')); ?>">詳しく見る、会社概要へ</a>
            </div>
        </div>

    </section>


    <section id="news">
        <div class="wrap">

            <h2 class="secTitle">
                <p class="title">
                    <span class="big">News</span>
                    <span class="small">TOPICS/PRESS RELEASE/MEDIA/RECRUIT</span>
                </p>
            </h2>
            <ul class="links">
                <?php
                // 最新の投稿3件を取得
                $args = array(
                    'posts_per_page' => 3, // 最新の3件を取得
                    'orderby'         => 'date', // 日付順で並び替え
                    'order'           => 'DESC' // 新しい順
                );
                $recent_posts = new WP_Query($args);

                // 投稿がある場合、リストを表示
                if ($recent_posts->have_posts()) :
                    while ($recent_posts->have_posts()) : $recent_posts->the_post();
                ?>
                        <li>
                            <a href="<?php the_permalink(); ?>">
                                <div class="text">
                                    <p class="info">
                                        <span class="date"><?php echo get_the_date('Y.m.d'); ?></span>
                                        <span class="cat">
                                            <?php
                                            $categories = get_the_category();
                                            if ($categories) {
                                                $category_names = array();
                                                foreach ($categories as $category) {
                                                    $category_names[] = $category->name;
                                                }
                                                echo implode(', ', $category_names);
                                            }
                                            ?>
                                        </span>
                                    </p>
                                    <p class="title"><?php the_title(); ?></p>
                                </div>
                                <div class="right">
                                    <div class="btn circle white mini"></div>
                                </div>
                            </a>
                        </li>
                <?php
                    endwhile;
                else :
                    echo '<li>No posts found.</li>';
                endif;
                wp_reset_postdata();
                ?>
            </ul>

            <a class="btn square" href="<?php echo esc_url(home_url('/news/')); ?>">ニュース一覧へ</a>
        </div>
    </section>





    <section id="works">
        <div class="wrap">
            <h2 class="secTitle">
                <p class="title">
                    <span class="big">Creative Works</span>
                </p>
                <p class="ja">
                    ノリット・ジャポンは、企画・コンセプトづくりからデザインまで、
                    <br>ブランドづくりを意識した幅広いクリエイティブワークを提供しています。
                </p>
            </h2>
            <ul class="links">
    <?php
    // カスタム投稿タイプ「works」から最新の投稿を取得
    $args = array(
        'post_type'      => 'works',    // カスタム投稿タイプ「works」
        'posts_per_page' => 9,         // すべての投稿を取得
        'orderby'        => 'date',     // 日付順で並び替え
        'order'          => 'DESC'      // 新しい順
    );
    $works_query = new WP_Query($args);

    // 投稿がある場合、リストを表示
    if ($works_query->have_posts()) :
        while ($works_query->have_posts()) : $works_query->the_post();
    ?>
            <li>
                <a href="<?php the_permalink(); ?>">
                    <div class="img" style="background-image: url(<?php echo esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>);"></div>
                    <p class="title"><?php the_title(); ?></p>
                </a>
            </li>
    <?php
        endwhile;
    else :
        echo '<li>No works found.</li>'; // 投稿が無い場合の表示
    endif;
    wp_reset_postdata(); // 投稿データをリセット
    ?>

    <li style="height: 0; margin: 0"></li>
    <li style="height: 0; margin: 0"></li>
</ul>

            <a class="btn square" href="<?php echo esc_url(home_url('/works/')); ?>">制作実績をもっと見る</a>
        </div>

    </section>



    <section id="umamy">

        <div class="bg"><img src="<?php echo esc_url(get_theme_file_uri('asset/img/top/umamy_bg.png')); ?>" alt=""></div>
        <div class="mask"></div>

        <div class="wrap">


            <h2 class="title">
                おいしい秋田を、
                <br>ぎゅっとひとさじ。
            </h2>
            <img class="logo" width="199" src="<?php echo esc_url(get_theme_file_uri('asset/img/top/umamy_logo.png')); ?>" alt="">
            <a class="black" href="https://www.umamy.jp/?srsltid=AfmBOooqLOZF1T2zlvPKfqHKGtVvzHYB2J5zW7x1c5y1eL72NkIWWB-5">
                UMAMYブランドサイトへ
                <img width="16" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/gaibu.png')); ?>" alt="外部サイトへ">
            </a>

        </div>

    </section>





</main>


<?php get_footer(); ?>