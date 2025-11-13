<?php get_header(); ?>

<!-- 現在のタグ情報を取得 -->
<?php $current_tag = get_queried_object(); ?>


<?php
// WP_Query を使ってカスタムクエリを作成
$args = array(
    'post_type' => array('post', 'project', 'works'), // 表示する投稿タイプ
    'tag'       => $current_tag->slug,               // 現在のタグのスラッグ
);

$query = new WP_Query($args);

// 記事がある場合のループ
if ($query->have_posts()) :
?>
    <main id="tagPage" class="tagPage">

        <section id="contentList" class="wrap">

            <?php get_template_part('parts/bread'); ?>

            <div class="titleWrap">
                <h2 class="secTitle">#<?php echo esc_html($current_tag->name); ?></h2>
            </div>

            <ul class="list">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="thumbnail">
                                    <?php the_post_thumbnail('full'); ?>
                                </div>
                            <?php endif; ?>

                            <p class="title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </p>

                            <!-- タグ一覧 -->
                            <?php
                            $post_tags = get_the_tags();
                            if ($post_tags) :
                            ?>
                                <ul>
                                    <?php foreach ($post_tags as $tag) : ?>
                                        <li>
                                            <a href="<?php echo get_tag_link($tag->term_id); ?>">
                                                #<?php echo esc_html($tag->name); ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>

                        </a>
                    </li>
                <?php endwhile; ?>

                <li style="height: 0; margin: 0;"></li>
                <li style="height: 0; margin: 0;"></li>

            <?php else : ?>
                <li>
                    <p>記事が見つかりませんでした。</p>
                </li>
            <?php endif; ?>

            </ul>


            <!-- クエリのリセット -->
            <?php wp_reset_postdata(); ?>

        </section>

    </main>



    <?php get_footer(); ?>