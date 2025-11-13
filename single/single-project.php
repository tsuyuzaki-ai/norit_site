<?php get_header(); ?>

<main id="projectSinglePage" class="singlePage">

    <section id="mv" class="single">

        <ul class="projects">
            <li>
                <div class="image">
                    <?php if (has_post_thumbnail()) : ?>
                        <img src="<?php the_post_thumbnail_url('full'); ?>" alt="">
                    <?php else : ?>
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/asset/img/common/no_image.png'); ?>" alt="No image">
                    <?php endif; ?>
                </div>

                <span class="mask"></span>
                <h2 class="mv_title">
                    <p class="cat">Project</p>

                    <p class="title"><?php the_title(); ?></p>

                    <ul class="tag">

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
                </h2>
            </li>
        </ul>

    </section>

    <section id="content" class="wrap">

    <?php get_template_part('parts/bread'); ?>
    
    <div class="content"><?php the_content(); ?></div>
    </section>

</main>

<?php get_footer(); ?>