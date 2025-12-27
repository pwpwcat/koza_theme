<?php get_header(); ?>
<?php $path = get_template_directory_uri(); ?>

<main id="news-archive" class="news-archive">
    <div class="l-inner">
        <div class="news-archive-mv">
            <h2 class="page-title page-title--typeB">
                お知らせ
            </h2>
        </div>
    </div>

    <section class="news-list">
        <div class="l-inner">
            <?php if (have_posts()) : ?>
                <ul class="news-archive__list">
                    <?php while (have_posts()) : the_post();
                        $tags = get_the_tags();
                        $tag_name = !empty($tags) ? esc_html($tags[0]->name) : 'お知らせ';
                    ?>
                        <li class="news-archive__item">
                            <div class="news-archive__inner">
                                <div class="news-archive__meta">
                                    <time datetime="<?php echo get_the_date('Y-m-d'); ?>" class="news-archive__date">
                                        <?php include get_template_directory() . '/svg/clock.svg'; ?>
                                        <?php echo get_the_date('Y.m.d'); ?>
                                    </time>
                                    <div class="news-archive__tag"><?php echo $tag_name; ?></div>
                                </div>
                                <div class="news-archive__title">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </div>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>

                <div class="pagination">
                    <?php
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => '&laquo; 前へ',
                        'next_text' => '次へ &raquo;',
                    ));
                    ?>
                </div>

            <?php else : ?>
                <p class="no-posts">現在、お知らせはありません。</p>
            <?php endif; ?>
        </div>
    </section>

    <?php get_template_part('template-parts/contact-cta'); ?>
</main>

<?php get_footer(); ?>