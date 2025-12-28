$(function () {
    //*************************
    //** ローディング
    //*************************
    $(window).on('load', function () {
        setTimeout(function () {
            $('#loading-screen').fadeOut('slow')
        }, 1300)
    })

    //*************************
    //** ハンバーガーメニュー
    //*************************
    const ham = $('#js-ham')
    const nav = $('#js-nav')
    // ハンバーガーメニューをクリックしたときの処理
    ham.on('click', function () {
        ham.toggleClass('active')
        nav.toggleClass('active')
    })
    // navの中のaタグをクリックしたときにクラスを消す処理
    nav.find('a').on('click', function () {
        ham.removeClass('active')
        nav.removeClass('active')
    })

    //*************************
    //** スクロールイン
    //*************************
    $(window).on('scroll', function () {
        $('.scroll-in').each(function () {
            // 要素の位置を取得
            const elementTop = $(this).offset().top
            const elementHeight = $(this).outerHeight()
            const triggerPoint = elementTop + 200 // 要素の上部から200pxの位置
            const windowBottom = $(window).scrollTop() + $(window).height()

            // 要素の20%が画面内に入ったらクラスを付与
            if (triggerPoint < windowBottom) {
                $(this).addClass('scroll-in-show') // クラスを付与
            }
        })
    })

    //*************************
    //** introduction fadein animation
    //*************************
    $(window).on('scroll', function () {
        $('.introduction').each(function () {
            const elementTop = $(this).offset().top
            const windowBottom = $(window).scrollTop() + $(window).height()

            // 画面内に入ったかどうかの判定
            if (elementTop < windowBottom) {
                const $this = $(this)

                setTimeout(function () {
                    $this.addClass('show')
                }, 600)
            }
        })
    })

    //*************************
    //** ページトップ
    //*************************
    $(window).on('scroll', function () {
        var scrollPosition = $(this).scrollTop() // 現在のスクロール位置を取得
        var scrollThreshold = 200 // クラスを付与するスクロール位置の閾値（ピクセル単位）

        if (scrollPosition > scrollThreshold) {
            $('.page-top').addClass('to-top')
        } else {
            $('.page-top').removeClass('to-top')
        }
    })

    //*************************
    //** ヘッダーの色変更（MV領域を超えたら）
    //*************************
    $(window).on('scroll', function () {
        // トップページまたは事務所紹介ページの場合のみ実行
        if ($('body').hasClass('home') || $('body').hasClass('pages-about')) {
            const scrollPosition = $(this).scrollTop()
            let mvHeight = 0

            // トップページの場合
            if ($('body').hasClass('home')) {
                mvHeight = $('.mv').outerHeight()
            }
            // 事務所紹介ページの場合
            else if ($('body').hasClass('pages-about')) {
                mvHeight = $('.mv').outerHeight()
            }

            // MV領域を超えたらクラスを追加
            if (scrollPosition > mvHeight) {
                $('.header').addClass('header--scrolled')
            } else {
                $('.header').removeClass('header--scrolled')
            }
        }
    })

    //*************************
    //** タブ機能
    //*************************
    const $tabButtons = $('.pages-tabs__button')
    const $tabContents = $('.pages-tabs__content')

    $tabButtons.on('click', function () {
        const tabIndex = $(this).data('tab')

        $tabButtons.removeClass('pages-tabs__button--active')
        $(this).addClass('pages-tabs__button--active')

        $tabContents.removeClass('pages-tabs__content--active')
        $(`[data-tab-content="${tabIndex}"]`).addClass(
            'pages-tabs__content--active'
        )
    })
})
