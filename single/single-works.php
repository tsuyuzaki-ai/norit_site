<?php get_header(); ?>

<main id="worksSinglePage" class="singlePage">

    <section id="content" class="wrap">

    <?php get_template_part('parts/bread'); ?>
    

        <ul class="worksSlide">

            <!-- スライド用カスタムフィールド (slide01 から slide08) をループで表示 -->
            <?php for ($i = 1; $i <= 8; $i++) : ?>
                <?php
                // カスタムフィールドから画像IDを取得
                $slide_image_id = get_post_meta(get_the_ID(), 'slide' . str_pad($i, 2, '0', STR_PAD_LEFT), true);

                // 画像IDが存在する場合、画像URLを取得
                if ($slide_image_id) :
                    $slide_image_url = wp_get_attachment_url($slide_image_id); // 画像URLを取得
                ?>
                    <li><img src="<?php echo esc_url($slide_image_url); ?>" alt=""></li>
                <?php endif; ?>
            <?php endfor; ?>

        </ul>

        <!-- スライダー下のサムネイル -->
        <ul class="thumbnails">
            <?php for ($i = 1; $i <= 8; $i++) : ?>
                <?php
                // カスタムフィールドから画像IDを取得
                $slide_image_id = get_post_meta(get_the_ID(), 'slide' . str_pad($i, 2, '0', STR_PAD_LEFT), true);

                // 画像IDが存在する場合、画像URLを取得
                if ($slide_image_id) :
                    $slide_image_url = wp_get_attachment_url($slide_image_id); // 画像URLを取得
                ?>
                    <li><img src="<?php echo esc_url($slide_image_url); ?>" alt=""></li>
                <?php else : ?>
                    <!-- 画像が存在しない場合、空のliを表示 (高さ0で) -->
                    <li style="height: 0;"></li>
                <?php endif; ?>
            <?php endfor; ?>
        </ul>





        <h2 class="pageTitle">
            <span class="big"><?php the_title(); ?></span>
            <span class="small"><?php echo esc_html(get_post_meta(get_the_ID(), 'sub_title', true)); ?></span>
        </h2>

        <div class="content"><?php the_content(); ?></div>

        <ul class="tags">

            <?php if ($tags = get_the_tags()) : ?>
                <?php foreach ($tags as $tag) : ?>
                    <li>
                        <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
                            #<?php echo esc_html($tag->name); ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>

        </ul>

        <a class="btn square" href="<?php echo esc_url(home_url('/works/')); ?>">制作実績をもっと見る</a>


    </section>

</main>

<?php get_footer(); ?>