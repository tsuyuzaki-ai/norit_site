<?php
/*
Template Name: contact
*/
?>


<?php get_header(); ?>

<main id="contactPage" class="fixedPage">


    <section id="content" class="wrap">

        <?php get_template_part('parts/bread'); ?>

        <h2 class="secTitle">Contact</h2>

        <p class="text">
            プロジェクトの依頼・ご相談や、当社サービスについて、採用についてなどお気軽にご相談ください。
            <br>オンライン相談も可能です。
        </p>

        <?php echo do_shortcode('[contact-form-7 id="b323662" title="お問合わせ"]'); ?>
    </section>

</main>

<?php get_footer(); ?>



