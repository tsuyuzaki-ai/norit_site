<?php get_header(); ?>

<main id="worksArchivePage" class="archivePage">

    <section id="contentList" class="wrap">

    <?php get_template_part('parts/bread'); ?>

        <div class="titleWrap">
            <h2 class="secTitle">Works</h2>
            <p class="text">
                ノリット・ジャポンは、企画・コンセプトづくりからデザインまで、
                <br class="pcOnly">ブランドづくりを意識した幅広いクリエイティブワークを提供しています。
            </p>
        </div>

        <!-- 記事一覧 -->
        <ul class="list">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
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

    </section>

</main>

<?php get_footer(); ?>