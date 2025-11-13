<?php get_header(); ?>

<main id="searchPage" class="searchPage">

    <section id="contentList" class="wrap">

        <!-- パンくず -->
        <?php get_template_part('parts/bread'); ?>
        <!-- パンくず -->

        <div class="titleWrap">
            <!-- 検索クエリを表示 -->
            <h2 class="secTitle">
                <?php if (get_search_query()) : ?>
                    Search Results for: <?php echo esc_html(get_search_query()); ?>
                <?php else : ?>
                    検索キーワードが入力されていません
                <?php endif; ?>
            </h2>
        </div>

        <!-- 記事一覧 -->
        <ul class="list">
            <?php
            // 検索ワードが入力されていない場合、検索結果を表示しない
            if (get_search_query()) :

                // 投稿、カスタム投稿「project」「works」を検索範囲に含める
                $args = [
                    'post_type'      => ['post', 'project', 'works'], // 検索対象の投稿タイプ
                    's'              => get_search_query(), // 検索クエリを取得
                ];
                $search_query = new WP_Query($args);

                if ($search_query->have_posts()) :
                    while ($search_query->have_posts()) : $search_query->the_post();
            ?>
                        <li>
                            <!-- サムネイル表示 -->
                            <a href="<?php the_permalink(); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php the_post_thumbnail_url('full'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/asset/img/common/no_image.png" alt="No Image">
                                <?php endif; ?>
                            </a>

                            <!-- タイトル -->
                            <p class="title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </p>

                        </li>
                    <?php endwhile; ?>

                    <!-- レイアウト調整用ダミー要素 -->
                    <li style="height: 0; margin: 0;"></li>
                    <li style="height: 0; margin: 0;"></li>

                <?php else : ?>
                    <li>
                        <p>該当する記事が見つかりませんでした。</p>
                    </li>
                <?php endif; ?>

                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <li>
                    <p>検索キーワードを入力してください。</p>
                </li>
            <?php endif; ?>
        </ul>

    </section>

</main>

<?php get_footer(); ?>