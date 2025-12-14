<?php $path = get_template_directory_uri(); ?>
<footer class="footer">
    <div class="footer__inner">
        <div class="footer__left">
            <div class="footer__leftTop">
                <div class="footer__logo">
                    <a href="<?php echo home_url(); ?>">
                        <img src="<?php echo $path ?>/images/logo.png" alt="<?php bloginfo('name'); ?>" class="img-responsive">
                    </a>
                </div>
                <div class="footer__certification">
                    <p><a href="">経営革新</a>等支援機関（関東財務局長及び関東経済産業局長認定）<br>情報処理支援機関（経済産業省認定）<br><a href="">経営革新</a>計画承認企業（沖縄県知事 第３３２号）
                    </p>
                </div>
            </div>
            <div class="footer__address">
                〒904-0031 沖縄県沖縄市上地2-11-7<a href="">（Googleマップで見る）</a>　※建物1Ｆが駐車場（無料）となります。
            </div>
        </div>
        <div class="footer__right">
            <ul class="footer__sns sns">
                <li class="sns__item">
                    <a href="">
                        <img src="<?php echo $path ?>/images/icon_x.png" alt="X">
                    </a>
                </li>
                <li class="sns__item">
                    <a href="">
                        <img src="<?php echo $path ?>/images/icon_tiktok.png" alt="X">
                    </a>
                </li>
            </ul>
            <a href="" class="footer__officeLink">事務所紹介</a>
            <small class="footer__copy">© <?php echo date('Y'); ?> KOZA Acounting Office</small>
        </div>
    </div>
</footer>
<script defer type="text/javascript" src="<?php echo $path ?>/js/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
<script defer type="text/javascript" src="<?php echo $path ?>/js/include.js"></script>
<?php wp_footer(); ?>
</body>

</html>