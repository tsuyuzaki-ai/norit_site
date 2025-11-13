<?php get_header(); ?>

<main id="errorPage">

    <div class="wrap">
        <h2>ページが見つかりませんでした</h2>
        <p>
            申し訳ございませんが、ご指定のページは見つかりませんでした。
            <br>入力されたURLが正しいかどうかをご確認いただき、再度お試しください。
        </p>

        <a href="<?php echo home_url(); ?>" class="btn square">
            ホームへ戻る 
        </a>
    </div>

</main>


<?php get_footer(); ?>