<section id="contact">
    <div class="wrap">
        <div class="left">
            <h2 class="secTitle">
                <img width="39" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/mail_white.png')); ?>" alt="メールアイコン">
                <p class="title">
                    <span class="big">Contact</span>
                </p>
            </h2>
            <p class="ja">
                プロジェクトの依頼・ご相談や、
                <br>当社サービスについて、採用についてなど
                <br>お気軽にご相談ください。
                <br>オンライン相談も可能です。
            </p>
        </div>
        <a class="btn clear circle" href="<?php echo esc_url(home_url('/contact/')); ?>"></a>

    </div>
</section>

<footer id="footer">
    <div class="wrap">

        <div class="flex">
            <div class="logo">
                <a href="<?php echo esc_url(home_url('/')); ?>"><img width="120" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/logo_black.png')); ?>" alt=""></a>
            </div>
            <div class="navWrap">
                <nav>
                    <ul>
                        <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About</a></li>
                        <li><a href="<?php echo esc_url(home_url('/project/')); ?>">Project</a></li>
                        <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News</a></li>
                        <li><a href="<?php echo esc_url(home_url('/works/')); ?>">Creative Works</a></li>
                        <li><a href="<?php echo esc_url(home_url('/recruit/')); ?>">Recruit</a></li>
                        <li><a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a></li>
                    </ul>
                </nav>
                <nav class="sns">
                    <p class="name">SNS</p>
                    <ul>
                        <li><a target="_blank" href="">X</a></li>
                        <li><a target="_blank" href="https://www.facebook.com/norit.jp/">Facebook</a></li>
                        <li><a target="_blank" href="https://www.instagram.com/noritjapon/">Instagram</a></li>
                        <li><a href="<?php echo esc_url(home_url('/privacy/')); ?>">プライバシーポリシー</a></li>
                        <!-- <li><a href="">情報セキュリティに関する方針</a></li> -->
                    </ul>
                </nav>
            </div>
            <div class="group">
                <p class="name">NORIT JAPON Group</p>
                <ul>
                    <li><a href="https://www.koisuru-kazuno.com/" target="_blank"><img width="105" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/kkc.png')); ?>" alt="株式会社恋する鹿角カンパニー"></a></li>
                    <li><a href="https://moedo.jp/" target="_blank"><img width="86" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/moedo.png')); ?>" alt="株式会社moedo"></a></li>
                    <li><a href="https://north-commerce.jp/" target="_blank"><img width="58" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/north.png')); ?>" alt="ノースコマース株式会社"></a></li>
                    <li><a href="https://michinoeki-tenno.jp/" target="_blank"><img width="125" src="<?php echo esc_url(get_theme_file_uri('asset/img/common/katagami.png')); ?>" alt="株式会社かたがみクラブ"></a></li>
                </ul>
            </div>
        </div>

        <div class="copy">
            <small>&copy;<?php echo date('Y'); ?> NORIT JAPON Co., Ltd. All Rights Reserved.</small>
        </div>
    </div>
</footer>

<script src="<?php echo esc_url(get_theme_file_uri('asset/js/jquery-3.6.0.min.js')); ?>"></script>
<script src="<?php echo esc_url(get_theme_file_uri('asset/js/jquery.inview.min.js')); ?>"></script>
<!-- <script src="<?php echo esc_url(get_theme_file_uri('asset/js/swiper-bundle.min.js')); ?>"></script> -->
<script src="<?php echo esc_url(get_theme_file_uri('asset/js/slick.min.js')); ?>"></script>

<script src="<?php echo esc_url(get_theme_file_uri('asset/js/slide.js')); ?>"></script>
<script src="<?php echo esc_url(get_theme_file_uri('main.js')); ?>"></script>

<?php wp_footer(); ?>

</body>

</html>