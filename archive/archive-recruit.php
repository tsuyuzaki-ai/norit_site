<?php get_header(); ?>

<main id="recruitArchivePage" class="archivePage">

    <section id="contentList" class="wrap">

    <?php get_template_part('parts/bread'); ?>

        <div class="titleWrap">
            <h2 class="secTitle">Recruit</h2>
            <p class="text">
                求人情報
            </p>
        </div>

        <!-- 記事一覧 -->
        <ul class="list">
            <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
                    <li>
                        <a href="<?php the_permalink(); ?>">
                            <!-- カスタムフィールド「company」 -->
                            <p class="company">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'company', true)); ?>
                            </p>

                            <!-- カスタムフィールド「section」 -->
                            <p class="section">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'section', true)); ?>
                            </p>

                            <!-- 記事タイトル -->
                            <p class="name">
                                <?php the_title(); ?>
                            </p>

                            <!-- カスタムフィールド「info」 -->
                            <p class="info">
                                <?php echo esc_html(get_post_meta(get_the_ID(), 'info', true)); ?>
                            </p>

                            <!-- ボタン -->
                            <div class="btn circle white mini"></div>
                        </a>
                    </li>
                <?php endwhile; ?>

                <li style="height: 0; margin: 0; border: none;"></li>
                <li style="height: 0; margin: 0; border: none;"></li>



            <?php else : ?>
                <li>
                    <p>記事が見つかりませんでした。</p>
                </li>
            <?php endif; ?>
        </ul>


    </section>

</main>

<?php get_footer(); ?>