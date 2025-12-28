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
                        $attachment_file = get_field('attachment_file');
                        $link_url = $attachment_file ? $attachment_file['url'] : get_permalink();
                        $has_file = !empty($attachment_file);
                    ?>
                        <li class="news-archive__item <?php echo $has_file ? 'has-attachment' : ''; ?>">
                            <div class="news-archive__inner">
                                <div class="news-archive__meta">
                                    <time datetime="<?php echo get_the_date('Y-m-d'); ?>" class="news-archive__date">
                                        <?php include get_template_directory() . '/svg/clock.svg'; ?>
                                        <?php echo get_the_date('Y.m.d'); ?>
                                    </time>
                                    <div class="news-archive__tag"><?php echo $tag_name; ?></div>
                                    <?php if ($has_file) : ?>
                                        <span class="news-archive__file-icon" title="添付ファイルあり">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                                                <polyline points="13 2 13 9 20 9"></polyline>
                                            </svg>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="news-archive__title">
                                    <a href="<?php echo esc_url($link_url); ?>" <?php echo $has_file ? 'target="_blank"' : ''; ?>>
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