<!DOCTYPE html>
<html lang="ja">
<?php $path = get_template_directory_uri(); ?>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <link rel="stylesheet" href="<?php echo $path ?>/css/reset.css">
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
                    <img src="<?php echo $path ?>/images/logo.png" alt="<?php bloginfo('name'); ?>" class="img-responsive">
                </a>
            </div>
            <nav class="header__nav">
                <ul class="header__utilityNav utilityNav">
                    <li class="utilityNav__item"><a href="/contact" class="utilityNav__link">お問い合わせ</a></li>
                    <li class="utilityNav__item"><a href="/recruit" class="utilityNav__link">採用情報</a></li>
                </ul>
                <ul class="header__mainNav mainNav">
                    <li class="mainNav__item">
                        <a href="" class="mainNav__link">料金・サービス<span class="mainNav__en">PRICE / SERVICE</span></a>
                    </li>
                    <li class="mainNav__item">
                        <a href="" class="mainNav__link">事務所紹介<span class="mainNav__en">OFFICE</span></a>
                    </li>
                    <li class="mainNav__item">
                        <a href="" class="mainNav__link">お知らせ<span class="mainNav__en">NEWS</span></a>
                    </li>
                    <li class="mainNav__item contact">
                        <a href="tel:098-933-6331">
                            <span>平日9:00〜17:30</span>
                            <?php include get_template_directory() . '/svg/tel.svg'; ?>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>