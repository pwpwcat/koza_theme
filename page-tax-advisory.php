<?php get_header(); ?>
<?php $path = get_template_directory_uri(); ?>

<main id="services" class="services tax-advisory bg">
    <div class="l-inner">
        <h2 class="page-title page-title--typeA">
            税務顧問<span>OUR SERVICES</span>
        </h2>
    </div>
    <section class="pages-introduction">
        <div class="l-inner">
            <div class="pages-introduction__heading">
                <h3 class="pages-introduction__title">顧問契約による安心感。</h3>
                <p class="pages-introduction__text">会計や税金のことでお困りのときには、<br>いつでも、どんなことでも<br>お気軽にご相談いただくことができます。<Br><br>信頼できる税理士事務所がそばにいるということは、<br>思いのほか心強いのではないでしょうか。</p>
            </div>
            <div class="pages-tabs" id="js-pages-tabs">
                <div class="pages-tabs__buttons">
                    <button class="pages-tabs__button pages-tabs__button--active" data-tab="0">企業(法人・個人)</button>
                    <button class="pages-tabs__button" data-tab="1">不動産オーナー</button>
                    <button class="pages-tabs__button" data-tab="2">クリニック(医科・歯科)</button>
                    <button class="pages-tabs__button" data-tab="3">学童・小規模保育</button>
                </div>
                <div class="pages-tabs__contents">
                    <div class="pages-tabs__content pages-tabs__content--active" data-tab-content="0">
                        <div class="tax-advisory-contents">
                            <div class="tax-advisory-contents__details">
                                <div class="tax-advisory-contents__inner">
                                    <h4>企業（個人・法人）</h4>
                                    <ul>
                                        <li>自計化支援（記帳代行プランあり）</li>
                                        <li>決算・税務申告</li>
                                        <li>税務相談・節税</li>
                                    </ul>
                                    <p>
                                        Ｍ＆Ａなど特殊なケースを除けば、税理士によって税金に大きく差が出ることはないと思います。<br>
                                        打つ手は限られているし、そんなに難しくないですから。<br>
                                        あらゆる節税対策をいっしょに検討して、スッキリしましょう。お客様に気持ちよく税金を納めていただくことも、わたしたち税理士の仕事です。
                                    </p>
                                </div>
                            </div>
                            <div class="tax-advisory-contents__image">
                                <img src="" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="pages-tabs__content" data-tab-content="1">不動産オーナーの内容</div>
                    <div class="pages-tabs__content" data-tab-content="2">クリニック(医科・歯科)の内容</div>
                    <div class="pages-tabs__content" data-tab-content="3">学童・小規模保育の内容</div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>