<!DOCTYPE html>
<html lang="ja">
<?php $pass = get_template_directory_uri(); ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $pass ?>/css/reset.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

    <?php
    // global $template; // テンプレートファイルのパスを取得
    // $temp_name = basename($template); // パスの最後の名前（ファイル名）を取得
    // echo '現在使用しているテンプレートファイル：'.$temp_name; // ファイル名の表示
    ?>

    <header class="header">
        <div class="header__inner">
            <div class="header__logo">
                <a href="<?php echo home_url(); ?>">
                    <img src="<?php echo $pass ?>/images/logo.png" alt="星野先生は今日も走る！">
                </a>
            </div>
            <div class="header__left">
                <ul class="header__headNav headNav">
                    <li class="headNav__item"><a href="#news">最新情報</a></li>
                    <li class="headNav__item"><a href="#trailer">予告編</a></li>
                    <li class="headNav__item"><a href="#introduction">イントロダクション</a></li>
                    <li class="headNav__item"><a href="#story">ストーリー</a></li>
                    <li class="headNav__item"><a href="#cast">キャスト</a></li>
                    <li class="headNav__item"><a href="#staff">スタッフ</a></li>
                    <li class="headNav__item"><a href="#theater">劇場情報</a></li>
                    <li class="headNav__item"><a href="#contact">お問い合わせ</a></li>
                </ul>
            </div>
            <button class="header__ham ham" id="js-ham">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        <nav class="header__nav nav" id="js-nav">
            <ul class="nav__items navItems">
                <li class="nav__item"><a href="#news">最新情報</a></li>
                <li class="nav__item"><a href="#trailer">予告編</a></li>
                <li class="nav__item"><a href="#introduction">イントロダクション</a></li>
                <li class="nav__item"><a href="#story">ストーリー</a></li>
                <li class="nav__item"><a href="#cast">キャスト</a></li>
                <li class="nav__item"><a href="#staff">スタッフ</a></li>
                <li class="nav__item"><a href="#theater">劇場情報</a></li>
                <li class="nav__item"><a href="#contact">お問い合わせ</a></li>
                <!-- <li class="nav__item sns">
                    <a href="https://x.com/WRA6NwO4eL59080" target="_blank" rel="noopener">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                            <path d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm297.1 84L257.3 234.6 379.4 396H283.8L209 298.1 123.3 396H75.8l111-126.9L69.7 116h98l67.7 89.5L313.6 116h47.5zM323.3 367.6L153.4 142.9H125.1L296.9 367.6h26.3z" />
                        </svg>
                    </a>
                </li> -->
            </ul>
        </nav>
    </header>
    <!-- <div class="sns-link">
        <ul>
            <li>
                <a href="https://x.com/WRA6NwO4eL59080" target="_blank" rel="noopener">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                        <path d="M64 32C28.7 32 0 60.7 0 96V416c0 35.3 28.7 64 64 64H384c35.3 0 64-28.7 64-64V96c0-35.3-28.7-64-64-64H64zm297.1 84L257.3 234.6 379.4 396H283.8L209 298.1 123.3 396H75.8l111-126.9L69.7 116h98l67.7 89.5L313.6 116h47.5zM323.3 367.6L153.4 142.9H125.1L296.9 367.6h26.3z" />
                    </svg>
                </a>
            </li>
        </ul>
    </div> -->
    <div class="page-top">
        <a href="#top">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e8eaed">
                <path d="m357-384 123-123 123 123 57-56-180-180-180 180 57 56ZM480-80q-83 0-156-31.5T197-197q-54-54-85.5-127T80-480q0-83 31.5-156T197-763q54-54 127-85.5T480-880q83 0 156 31.5T763-763q54 54 85.5 127T880-480q0 83-31.5 156T763-197q-54 54-127 85.5T480-80Zm0-80q134 0 227-93t93-227q0-134-93-227t-227-93q-134 0-227 93t-93 227q0 134 93 227t227 93Zm0-320Z" />
            </svg>
        </a>
    </div>