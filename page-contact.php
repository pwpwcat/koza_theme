<?php
/*
Template Name: お問い合わせ
*/
?>
<?php get_header(); ?>

<main id="contact">
    <div class="l-inner">
        <section class="contact-section">
            <div class="contact-header">
                <h1 class="contact-header__title">お問い合わせ</h1>
                <p class="contact-header__subtitle">CONTACT</p>
            </div>

            <div class="contact-content">
                <?php
                // 固定ページの本文を表示（Contact Form 7のショートコードを含む）
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        the_content();
                    endwhile;
                endif;
                ?>
            </div>
        </section>
    </div>
</main>

<?php get_footer(); ?>