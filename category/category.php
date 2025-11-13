<?php get_header(); ?>

<main id="archivePage" class="categoryPage">

    <section id="contentList" class="wrap">


    <?php get_template_part('parts/bread'); ?>


        <div class="titleWrap">
            <h2 class="secTitle">News</h2>
        </div>

        <!-- カテゴリー一覧 -->
        <ul class="cat">

            <!-- Allのリンク -->
            <li><a href="<?php echo esc_url(home_url('/news/')); ?>">All</a></li>

            <?php
            $categories = get_categories();
            foreach ($categories as $category) : ?>
                <li>
                    <a href="<?php echo get_category_link($category->term_id); ?>">
                        <?php echo esc_html($category->name); ?>
                    </a>
                </li>
            <?php endforeach; ?>
            
        </ul>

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

                        <!-- 普通の投稿なら投稿日 -->
                        <?php if (get_post_type() === 'post') : ?>
                            <p class="date"><?php echo get_the_date('Y.m.d'); ?></p>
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