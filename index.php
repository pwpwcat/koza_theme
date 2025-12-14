<?php get_header(); ?>
<?php $path = get_template_directory_uri(); ?>

<main id="top">
    <div class="main-mv">
        <div class="main-mv__image">
            <img src="<?php echo $path ?>/images/mv.jpg" alt="クラウド会計の導入はお任せください">
        </div>
    </div>
    <section class="main-pickup">
        <div class="l-inner">
            <h2>ピックアップ<span>PICK UP</span></h2>
            <ul class="main-pickup__list">
                <li class="main-pickup__item">
                    <a href="" class="main-pickup__link">
                        <div class="main-pickup__image">
                            <img src="" alt="">
                        </div>
                        <div class="main-pickup__content">
                            <p class="main-pickup__text">インボイス制度を「ゲームでわかり
                                やすく」に挑戦</p>
                        </div>
                    </a>
                </li>
                <li class="main-pickup__item">
                    <a href="" class="main-pickup__link">
                        <div class="main-pickup__image">
                            <img src="" alt="">
                        </div>
                        <div class="main-pickup__content">
                            <p class="main-pickup__text">地域密着型の会計事務所の取組み</p>
                        </div>
                    </a>
                </li>
                <li class="main-pickup__item">
                    <a href="" class="main-pickup__link">
                        <div class="main-pickup__image">
                            <img src="" alt="">
                        </div>
                        <div class="main-pickup__content">
                            <p class="main-pickup__text">TikTokで税務情報を発信開始</p>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <section class="main-news">
        <div class="l-inner">
            <h2>最新のお知らせ<span>LATEST NEWS</span></h2>
            <ul>
                <li>
                    <a href="">
                        <div>
                            <time datetime="2024-05-01">2024.05.01</time>
                            <div class="tag">セミナー/登壇</div>
                        </div>
                        <div>
                            沖縄商工会議所主催 年末調整セミナー開催のお知らせ
                        </div>
                    </a>
                </li>
                <li>
                    <a href="">
                        <div>
                            <time datetime="2024-05-01">2024.05.01</time>
                            <div class="tag">セミナー/登壇</div>
                        </div>
                        <div>
                            沖縄商工会議所主催 年末調整セミナー開催のお知らせ
                        </div>
                    </a>
                </li>
                <li>
                    <a href="">
                        <div>
                            <time datetime="2024-05-01">2024.05.01</time>
                            <div class="tag">セミナー/登壇</div>
                        </div>
                        <div>
                            コザ信用金庫主催の<相続相談会>を担当しています<span>次回の開催予定はこちらをご覧ください。</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </section>
    <section class="main-advantage">
        <div class="l-inner">
            <h2>コザ会計事務所が選ばれる<br>4つの理由<span>ADVANTAGE</span></h2>
            <ul>
                <li>
                    <div>
                        <div class="icon">
                            <img src="<?php echo $path ?>/images/adv_icon01.png" alt="">
                        </div>
                        <h3>相談しやすい</h3>
                    </div>
                    <ul>
                        <li>所長・スタッフの腰が低い</li>
                        <li>士業特有の圧迫感がない</li>
                    </ul>
                </li>
            </ul>
        </div>
    </section>
    <section class="main-price">
        <div class="l-inner">
            <h2>料金・サービス<span>PRICE / SERVICE</span></h2>
            <h3>法人・個人事業主のお客様</h3>
            <ul>
                <li>
                    <div>
                        <img src="<?php echo $path ?>/images/price_icon01.png" alt="">
                    </div>
                    <h3>税務顧問</h3>
                    <p>税理士事務所の一般的な顧問契約です。</p>
                    <div>
                        <div>［月次報酬］</div>
                        <div>22,000<span>円〜 /月</span></div>
                        <div>［決算申告報酬］</div>
                        <div>132,000<span>円〜 /月</span></div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <?php get_template_part('template-parts/contact-cta'); ?>
</main>

<?php get_footer(); ?>