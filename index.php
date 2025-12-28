<?php get_header(); ?>
<?php $path = get_template_directory_uri(); ?>

<main id="top">
    <div class="main-mv mv">
        <div class="main-mv__image">
            <img src="<?php echo $path ?>/images/mv.jpg" alt="クラウド会計の導入はお任せください">
        </div>
    </div>
    <section class="main-pickup">
        <div class="l-inner">
            <h2>ピックアップ<span>PICK UP</span></h2>
            <ul class="main-pickup__list">
                <?php
                // ピックアップ記事を取得（1,2,3の順で表示）
                $pickup_posts = array();
                for ($i = 1; $i <= 3; $i++) {
                    $args = array(
                        'post_type' => 'post',
                        'posts_per_page' => 1,
                        'category_name' => 'news',
                        'meta_query' => array(
                            array(
                                'key' => 'pickup_order',
                                'value' => $i,
                                'compare' => '='
                            )
                        )
                    );
                    $query = new WP_Query($args);
                    if ($query->have_posts()) {
                        $pickup_posts[$i] = $query->posts[0];
                    }
                    wp_reset_postdata();
                }

                // 1,2,3の順で表示
                for ($i = 1; $i <= 3; $i++) :
                    if (isset($pickup_posts[$i])) :
                        $post = $pickup_posts[$i];
                        setup_postdata($post);
                        $attachment_file = get_field('attachment_file', $post->ID);
                        $link_url = $attachment_file ? $attachment_file['url'] : get_permalink($post->ID);
                        $thumbnail = get_the_post_thumbnail_url($post->ID, 'medium');
                        ?>
                        <li class="main-pickup__item">
                            <a href="<?php echo esc_url($link_url); ?>" class="main-pickup__link" <?php echo $attachment_file ? 'target="_blank"' : ''; ?>>
                                <div class="main-pickup__image">
                                    <?php if ($thumbnail) : ?>
                                        <img src="<?php echo esc_url($thumbnail); ?>" alt="<?php echo esc_attr(get_the_title($post->ID)); ?>">
                                    <?php else : ?>
                                        <img src="<?php echo $path ?>/images/no-image.jpg" alt="<?php echo esc_attr(get_the_title($post->ID)); ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="main-pickup__content">
                                    <p class="main-pickup__text"><?php echo esc_html(get_the_title($post->ID)); ?></p>
                                </div>
                            </a>
                        </li>
                        <?php
                        wp_reset_postdata();
                    endif;
                endfor;
                ?>
            </ul>
        </div>
    </section>
    <section class="main-news">
        <div class="l-inner">
            <h2>最新のお知らせ<span>LATEST NEWS</span></h2>
            <ul class="main-news__list">
                <li class="main-news__item">
                    <div href="" class="main-news__inner">
                        <div class="main-news__meta">
                            <time datetime="2024-05-01" class="main-news__date"><?php include get_template_directory() . '/svg/clock.svg'; ?>2024.05.01</time>
                            <div class="main-news__tag">セミナー/登壇</div>
                        </div>
                        <div class="main-news__title">
                            <a href="">
                                沖縄商工会議所主催 年末調整セミナー開催のお知らせ
                                <div class="more">
                                    more <?php include get_template_directory() . '/svg/arrow.svg'; ?>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>
                <li class="main-news__item">
                    <div class="main-news__inner">
                        <div class="main-news__meta">
                            <time datetime="2024-05-01" class="main-news__date"><?php include get_template_directory() . '/svg/clock.svg'; ?>2024.05.01</time>
                            <div class="main-news__tag">セミナー/登壇</div>
                        </div>
                        <div class="main-news__title">
                            <a href="">
                                沖縄商工会議所主催 年末調整セミナー開催のお知らせ
                                <div class="more">
                                    more <?php include get_template_directory() . '/svg/arrow.svg'; ?>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>
                <li class="main-news__item">
                    <div class="main-news__inner">
                        <div class="main-news__meta">
                            <time datetime="2024-05-01" class="main-news__date"><?php include get_template_directory() . '/svg/clock.svg'; ?>2024.05.01</time>
                            <div class="main-news__tag">セミナー/登壇</div>
                        </div>
                        <div class="main-news__title">
                            コザ信用金庫主催の<相続相談会>を担当しています<span>次回の開催予定は<a href="">こちら</a>をご覧ください。</span>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <section class="main-advantage">
        <div class="l-inner">
            <h2>コザ会計事務所が選ばれる<br>4つの理由<span>ADVANTAGE</span></h2>
            <ul class="main-advantage__list">
                <li class="main-advantage__item">
                    <div class="main-advantage__header">
                        <div class="main-advantage__icon">
                            <img src="<?php echo $path ?>/images/adv_icon01.png" alt="">
                        </div>
                        <h3 class="main-advantage__title">相談しやすい</h3>
                    </div>
                    <ul class="main-advantage__details">
                        <li class="main-advantage__detail">所長・スタッフの<br>腰が低い</li>
                        <li class="main-advantage__detail">士業特有の圧迫感がない</li>
                    </ul>
                </li>
                <li class="main-advantage__item">
                    <div class="main-advantage__header">
                        <div class="main-advantage__icon">
                            <img src="<?php echo $path ?>/images/adv_icon02.png" alt="">
                        </div>
                        <h3 class="main-advantage__title">会計を重視</h3>
                    </div>
                    <ul class="main-advantage__details">
                        <li class="main-advantage__detail">クラウド会計が得意</li>
                        <li class="main-advantage__detail">会計を経営に活かす</li>
                    </ul>
                </li>
                <li class="main-advantage__item">
                    <div class="main-advantage__header">
                        <div class="main-advantage__icon">
                            <img src="<?php echo $path ?>/images/adv_icon03.png" alt="">
                        </div>
                        <h3 class="main-advantage__title">給与ソフトが安い</h3>
                    </div>
                    <ul class="main-advantage__details">
                        <li class="main-advantage__detail">月額550円</li>
                        <li class="main-advantage__detail">使いやすさ◎</li>
                        <li class="main-advantage__detail">詳細は<a href="">こちら</a></li>
                    </ul>
                </li>
                <li class="main-advantage__item">
                    <div class="main-advantage__header">
                        <div class="main-advantage__icon">
                            <img src="<?php echo $path ?>/images/adv_icon04.png" alt="">
                        </div>
                        <h3 class="main-advantage__title">相続に強い</h3>
                    </div>
                    <ul class="main-advantage__details">
                        <li class="main-advantage__detail">経験豊富</li>
                        <li class="main-advantage__detail">税理士が対応</li>
                        <li class="main-advantage__detail">わかりやすさ◎</li>
                    </ul>
                </li>
            </ul>
        </div>
    </section>
    <section class="main-price">
        <div class="l-inner">
            <h2>料金・サービス<span>PRICE / SERVICE</span></h2>
            <h3 class="main-price__subtitle">法人・個人事業主のお客様</h3>
            <ul class="main-price__list">
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon01.png" alt="">
                    </div>
                    <h3 class="main-price__title">税務顧問</h3>
                    <p class="main-price__description">税理士事務所の一般的な顧問契約です。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［月次報酬］</div>
                        <div class="main-price__feeAmount">22,000<span class="main-price__feeUnit">円〜 /月</span></div>
                        <div class="main-price__feeLabel">［決算申告報酬］</div>
                        <div class="main-price__feeAmount">132,000<span class="main-price__feeUnit">円〜 /月</span></div>
                    </div>
                </li>
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon02.png" alt="">
                    </div>
                    <h3 class="main-price__title">税務顧問</h3>
                    <p class="main-price__description">税理士事務所の一般的な顧問契約です。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［月次報酬］</div>
                        <div class="main-price__feeAmount">22,000<span class="main-price__feeUnit">円〜 /月</span></div>
                        <div class="main-price__feeLabel">［決算申告報酬］</div>
                        <div class="main-price__feeAmount">132,000<span class="main-price__feeUnit">円〜 /月</span></div>
                    </div>
                </li>
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon03.png" alt="">
                    </div>
                    <h3 class="main-price__title">税務顧問</h3>
                    <p class="main-price__description">税理士事務所の一般的な顧問契約です。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［月次報酬］</div>
                        <div class="main-price__feeAmount">22,000<span class="main-price__feeUnit">円〜 /月</span></div>
                        <div class="main-price__feeLabel">［決算申告報酬］</div>
                        <div class="main-price__feeAmount">132,000<span class="main-price__feeUnit">円〜 /月</span></div>
                    </div>
                </li>
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon04.png" alt="">
                    </div>
                    <h3 class="main-price__title">補助金コンサルティング</h3>
                    <p class="main-price__description">顧問契約のお客様限定のオプションサービスです。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［［採択報酬］</div>
                        <div class="main-price__feeAmount">10<span class="main-price__feeUnit black">% （着手金なし）</span></div>
                    </div>
                </li>
            </ul>
            <h3 class="main-price__subtitle">相続のお客様</h3>
            <ul class="main-price__list">
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon05.png" alt="">
                    </div>
                    <h3 class="main-price__title">税務顧問</h3>
                    <p class="main-price__description">税理士事務所の一般的な顧問契約です。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［月次報酬］</div>
                        <div class="main-price__feeAmount">22,000<span class="main-price__feeUnit">円〜 /月</span></div>
                        <div class="main-price__feeLabel">［決算申告報酬］</div>
                        <div class="main-price__feeAmount">132,000<span class="main-price__feeUnit">円〜 /月</span></div>
                    </div>
                </li>
                <li class="main-price__item">
                    <div class="main-price__icon">
                        <img src="<?php echo $path ?>/images/price_icon06.png" alt="">
                    </div>
                    <h3 class="main-price__title">相続コンサルティング</h3>
                    <p class="main-price__description">法人設立から相続対策まで、方策をアドバイスします。</p>
                    <div class="main-price__fees">
                        <div class="main-price__feeLabel">［コンサルティング報酬］</div>
                        <div class="main-price__feeAmount">165,000<span class="main-price__feeUnit">円〜</span></div>
                    </div>
                </li>
            </ul>
        </div>
    </section>
    <?php get_template_part('template-parts/contact-cta'); ?>
</main>

<?php get_footer(); ?>