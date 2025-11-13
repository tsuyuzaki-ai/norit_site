<?php get_header(); ?>

<main id="recruitSinglePage" class="singlePage">

    <section id="content" class="wrap">

        <?php get_template_part('parts/bread'); ?>

        <h2 class="pageTitle">
            <span class="big"><?php the_title(); ?></span>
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


        <div class="gray_box">
            <p class="apply"><?php the_title(); ?><br class="spOnly">に応募する</p>
            <a class="btn square" href="<?php echo esc_url(home_url('/contact/')); ?>">お問い合わせフォームへ</a>
        </div>


    </section>

</main>

<?php get_footer(); ?>