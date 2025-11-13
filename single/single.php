<?php get_header(); ?>

<main id="singlePage" class="singlePage">


    <section id="content" class="wrap">

    <?php get_template_part('parts/bread'); ?>

        <div class="mv">
            <?php if (has_post_thumbnail()) : ?>
                <img src="<?php the_post_thumbnail_url('full'); ?>" alt="">
            <?php else : ?>
                <img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/common/no_image.png'); ?>" alt="No image">
            <?php endif; ?>
        </div>

        <h2 class="title"><?php the_title(); ?></h2>
        <p class="date"><?php echo get_the_date('Y.m.d'); ?></p>

        <div class="content"><?php the_content(); ?></div>

        <a class="btn square" href="<?php echo esc_url(home_url('/news/')); ?>">ニュース一覧へ</a>


    </section>

</main>

<?php get_footer(); ?>