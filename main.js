


/* --------------------------------------------------------------------
スムーススクロール
-------------------------------------------------------------------- */

$(function () {
    $('a[href^="#"]').click(function () {
        var adjust = 0;
        var speed = 400;
        var href = $(this).attr("href");
        var target = $(href == "#" || href == "" ? 'html' : href);
        var position = target.offset().top + adjust;
        $('body,html').animate({ scrollTop: position }, speed, 'swing');
        return false;
    });
});


/* --------------------------------------------------------------------
ハンバーガーメニュー
-------------------------------------------------------------------- */
$(document).ready(function () {
    var isAnimating = false;

    function toggleMenu() {
        if (isAnimating) return;

        isAnimating = true;

        var header = $('#header');
        var body = $('body');
        var mask = $("#header .mask");
        var menuItems = $('.headerNav ul li');



        header.toggleClass('open');
        body.toggleClass('open');

        if (header.hasClass('open')) {

            mask.css('display', 'block');
            setTimeout(function () {
                mask.css('opacity', '1');
                mask.css('visibility', 'visible');

                // メニュー項目に.activeクラスを追加
                menuItems.each(function (index) {
                    var menuItem = $(this);
                    menuItem.find('span > span').addClass('active');
                });

                setTimeout(function () {
                    isAnimating = false;
                }, 500); // アニメーション時間と同じに設定
            }, 10);

        } else {
            mask.css('opacity', '0');
            mask.css('visibility', 'hidden');

            // メニュー項目から.activeクラスを削除
            menuItems.find('span > span').removeClass('active');

            setTimeout(function () {
                mask.css('display', 'none');
                isAnimating = false;
            }, 500); // アニメーション時間と同じに設定
        }

        $('.headerWrap .search').toggleClass('active');

    }

    $('.ham').click(toggleMenu);
    $('#header .mask').click(toggleMenu);
    $('#sticky .search').click(toggleMenu);
});


$('a[href*="#"]').on('click', function () {
    $('#header').removeClass('open');
    $('body').removeClass('open');
});


/* --------------------------------------------------------------------
英語とか数字(半角文字)だけのタグがあったらJakarta
-------------------------------------------------------------------- */
$(document).ready(function () {
    $('body').find('*').each(function () {
        // テキストコンテンツを取得
        var textContent = $(this).text().trim();

        // テキストが空でない場合のみ処理を行う
        if (textContent !== '') {
            // 全角文字が含まれているかどうかをチェック
            if (!containsFullWidthCharacters(textContent)) {
                // 全角文字が含まれていない場合、Jakartaフォントファミリーを適用するクラスを追加
                $(this).addClass('jakarta');
            }
        }
    });
});

// 全角文字が含まれているかどうかを判定する関数
function containsFullWidthCharacters(text) {
    var fullWidthRegex = /[^\u0000-\u00FF]/; // 全角文字の正規表現
    return fullWidthRegex.test(text);
}




/* --------------------------------------------------------------------
サムネイル高さ
-------------------------------------------------------------------- */
$(window).on('resize', function () {
    // 要素の幅を取得して高さを設定
    $('#topPage #project .list li .image').height(function () {
        return $(this).width() * 2 / 3;
    });
    $('#topPage #works .links li .img').height(function () {
        return $(this).width() * 240 / 310;
    });
});




/* --------------------------------------------------------------------
トップページ About 要素の高さ
-------------------------------------------------------------------- */
$(window).on('resize', function () {
    $('#topPage #about').height($('#topPage #about').width() * 884 / 1200);

    $('#topPage #about .bg').height($('#topPage #about .bg').width() * 758 / 835);
    $('#topPage #about .img').height($('#topPage #about .img').width() * 758 / 650);

    if ($(window).width() > 768) {
        $('#topPage #about .about').height($('#topPage #about .about').width() * 650 / 650);
    }

}).trigger('resize'); // 初回調整のためにトリガー





/* --------------------------------------------------------------------
MVスライド
-------------------------------------------------------------------- */

$(window).on('load', function () {

    // トップページ用の処理
    if ($('#topPage #mv').length) {
        // slick を適用
        $("#topPage #mv ul.projects").slick({
            fade: true,
            autoplay: true,
            autoplaySpeed: 4000,
            slidesToShow: 1,
            slidesToScroll: 1,
            centerMode: true,
            speed: 2000,
            pauseOnHover: false,
            responsive: [
                {
                    breakpoint: 768,
                    settings: {}
                },
            ]
        });

        // スライダー初期化後の調整（最初のスライドの拡大防止）
        $('#topPage #mv ul.projects .slick-active .scale').each(function () {
            var $this = $(this);
            $this.removeClass('scale');
            setTimeout(function () {
                $this.addClass('scale');
            }, 10);
        });

        // ヘッダーデザイン変更の処理
        handleHeaderDesign($('#topPage #mv'));
    }

    // シングルページ用の処理
    if ($('#mv.single').length) {
        handleHeaderDesign($('#mv.single'));
    }
});

// ヘッダーデザイン変更処理を関数化
function handleHeaderDesign(mvElement) {
    var mvHeight = mvElement.outerHeight(); // 対象の #mv 要素の高さを取得

    $(window).on('scroll', function () {
        var scroll = $(window).scrollTop();

        if (scroll > mvHeight) {
            $('#header').addClass('scroll');
        } else {
            $('#header').removeClass('scroll');
        }
    });

    // ウィンドウのリサイズに対応
    $(window).on('resize', function () {
        mvHeight = mvElement.outerHeight(); // 高さを再取得
    });
}

// #mv が存在しないページでの初期設定
$(document).ready(function () {
    if (!$('#mv').length) {
        $('#header').addClass('scroll');
    }
});








/* --------------------------------------------------------------------
TOPICS スライド
-------------------------------------------------------------------- */
$("#topPage #mv ul.topics").slick({
    fade: true,
    autoplay: true, // 自動再生
    autoplaySpeed: 3000, // 再生速度（ミリ秒設定） 1000ミリ秒=1秒
    slidesToShow: 1, // 表示するスライド枚数
    slidesToScroll: 1, // スライドする数
    speed: 2000,
});



/* --------------------------------------------------------------------
ページ遷移時のアニメーション
-------------------------------------------------------------------- */

// bodyふわっと出現
document.addEventListener("DOMContentLoaded", function () {
    document.body.classList.add("fade-in");
});







/* --------------------------------------------------------------------
NEWS ホバーアニメーション
-------------------------------------------------------------------- */
$(document).ready(function () {
    $('#news .links a').hover(
        function () {
            $(this).find('.btn').toggleClass('white');
        }
    );
});


/* --------------------------------------------------------------------
リンクボタン ホバーアニメーション（背景グラデーションのせいで複雑）
-------------------------------------------------------------------- */
$(document).ready(function () {

    // スクエア スクエア スクエア スクエア スクエア スクエア スクエア スクエア スクエア スクエア スクエア

    // .btn.squareと.btn.square.whiteを丸っと.squareWrapで囲む
    $('.btn.square, .btn.square.white').each(function () {
        $(this).wrapAll('<div class="squareWrap"></div>');
    });

    // 各.btn.squareに対してwhiteクラスを追加して初期非表示にする
    $('.btn.square').each(function () {
        var $clone = $(this).clone().addClass('white');
        $(this).after($clone);
    });


    // サークル サークル サークル サークル サークル サークル サークル サークル サークル サークル サークル

    // .btn.circleと.btn.circle.whiteを丸っと.circleWrapで囲む
    $('.btn.circle, .btn.circle.white').each(function () {
        var $parent = $(this).parent(); // 親要素を取得
        if (!$parent.hasClass('circleWrap') && !$parent.hasClass('circleWrap.mini')) {
            $(this).wrap('<div class="circleWrap"></div>');
        }
    });

    // 各.btn.circleに対してwhiteクラスを追加して初期非表示にする
    $('.btn.circle').each(function () {
        var $clone = $(this).clone().addClass('white');
        $(this).after($clone);
    });

    // ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ ミニ

    $('.btn.circle.mini').each(function () {
        var $parent = $(this).parent().addClass('mini'); // 親要素を取得
        var $children = $(this).parent().children();
        $children.eq(1).removeClass('white'); // 2番目の子要素から.whiteクラスを除去
    });


});








/* --------------------------------------------------------------------
ローディング
-------------------------------------------------------------------- */
window.onload = function () {
    const spinner = document.getElementById('loading');
    spinner.classList.add('loaded');

    /* --------------------------------------------------------------------
    インビューここに入れる
    -------------------------------------------------------------------- */
    $(function () {

        $("#topPage #mv .projects").on("inview", function () {
            $(this).addClass("active");
        });
        $("#about .about").on("inview", function () {
            $(this).addClass("active");
        });
        $("#umamy").on("inview", function () {
            $(this).addClass("active");
        });
    });

}


/* --------------------------------------------------------------------
ページロード時に一番上にスクロール
-------------------------------------------------------------------- */

$(document).ready(function () {
    $(window).scrollTop(0);
});



/* --------------------------------------------------------------------
MVないページはヘッダー分main上に余白を設ける
-------------------------------------------------------------------- */
$(document).ready(function () {
    // #mvが存在しない場合
    if ($('#mv').length === 0) {
        // ウィンドウ幅を取得
        var windowWidth = $(window).width();

        // #headerの高さを取得
        var headerHeight = $('#header').outerHeight();

        // 幅が768pxより大きい場合のみ+40
        if (windowWidth > 768) {
            headerHeight += 40;
        }else{
            headerHeight += 20;
        }

        // mainにpadding-topを設定
        $('main').css('padding-top', headerHeight + 'px');
    }
});



/* -----------------------------------------------------
Project＆Works詳細ページ
横並びのブロックにクラス付与
----------------------------------------------------- */
jQuery(document).ready(function ($) {
    // .wp-block-columns の中に特定の子がいるかチェック
    $('.wp-block-columns').each(function () {
        if ($(this).find('.wp-block-column[style="flex-basis:20%"]').length > 0) {
            // 条件を満たす場合にクラスを付与
            $(this).addClass('box');
        }
    });
});



/* -----------------------------------------------------
Project＆Works詳細ページ
PC画面でサブタイトル追従
----------------------------------------------------- */

$(document).ready(function () {
    if ($(window).width() > 768) { // PCサイズのみ有効
        $('#projectSinglePage [style="flex-basis:20%"] p, #worksSinglePage [style="flex-basis:20%"] p').each(function () {
            const $this = $(this);
            const offset = $this.offset().top - 140; // 固定タイミングを60px上に調整
            const contentBottom = $('#content').offset().top + $('#content').outerHeight() - 500; // #contentの下端を取得

            $(window).on('scroll', function () {
                const scrollTop = $(window).scrollTop();

                if (scrollTop > offset && scrollTop + $this.outerHeight() < contentBottom) {
                    $this.addClass('fixed').removeClass('stopped');
                } else if (scrollTop + $this.outerHeight() >= contentBottom) {
                    $this.removeClass('fixed').addClass('stopped');
                } else {
                    $this.removeClass('fixed stopped');
                }
            });
        });
    }
});





/* --------------------------------------------------------------------
Worksページ スライド
-------------------------------------------------------------------- */
$(".worksSlide").slick({
    fade: true,
    autoplay: true, // 自動再生
    autoplaySpeed: 3000, // 再生速度（ミリ秒設定） 1000ミリ秒=1秒
    slidesToShow: 1, // 表示するスライド枚数
    slidesToScroll: 1,// スライドする数
    speed: 1000,
    prevArrow: '<div class="slide-arrow prev-arrow">',
    nextArrow: '<div class="slide-arrow next-arrow">',

    responsive: [
        {
            breakpoint: 768, // 768px以下の場合
            settings: {
                // centerPadding: '10%',// 両端の見切れるスライド幅
            }
        },
    ]
});


// サムネイルクリックでスライドを切り替え
$('.thumbnails li').on('click', function () {
    var index = $(this).index(); // サムネイルのインデックスを取得
    $(".worksSlide").slick('slickGoTo', index); // インデックスのスライドに移動
});



/* --------------------------------------------------------------------
カテゴリーページのメニューにactive付与
-------------------------------------------------------------------- */
$(document).ready(function () {
    // 現在のURLを取得
    var currentUrl = window.location.href;

    // 各カテゴリーリンクをループして、URLが一致するかチェック
    $('.categoryPage .cat .jakarta a').each(function () {
        var linkUrl = $(this).attr('href');

        // リンクURLと現在のURLが一致したら、その親<li>に.activeを追加
        if (currentUrl.indexOf(linkUrl) !== -1) {
            $(this).parent('li').addClass('active');
        }
    });
});

/* --------------------------------------------------------------------
一覧ページのサムネイル高さ
-------------------------------------------------------------------- */
$(document).ready(function () {
    function adjustImageHeight() {
        // #contentList .list img を対象にする
        $('#contentList .list img').each(function () {
            // 画像の幅を取得
            var imgWidth = $(this).width();

            // 高さを計算: (幅 ÷ 310) * 240
            var imgHeight = (imgWidth / 310) * 240;

            // 高さを画像に設定
            $(this).height(imgHeight);
        });
    }

    // 初期読み込み時に画像高さを調整
    adjustImageHeight();

    // 画面幅が変更されたときに画像高さを再調整
    $(window).resize(function () {
        adjustImageHeight();
    });
});

/* --------------------------------------------------------------------
お問合わせページ
-------------------------------------------------------------------- */

// 入力された文字数をカウント
$(document).ready(function() {
    var maxLength = 2000;

    $('.wpcf7-textarea').on('input', function() {
        var currentLength = $(this).val().length;
        $('.count').text(currentLength + '/' + maxLength);
    });
});

// リンク追加
$(document).ready(function() {
    $('span.wpcf7-list-item-label:contains("プライバシーポリシーに同意する")').each(function() {
        $(this).html($(this).html().replace("プライバシーポリシーに同意する", '<a href="https://www.norit.jp/privacy" target="_blank">プライバシーポリシー</a>に同意する'));
    });
});
