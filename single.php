<?php get_header(); ?>

<div class='wrap'>

      <article <?php post_class(); ?>>
      <?php if ( is_user_logged_in() ) : ?>
        <h1>
          <?php $title = get_the_title(); ?>
          <?= wp_strip_all_tags($title); ?>
        </h1>
      <?php endif; ?>
        <?php $content = get_the_content(); ?>
        <?= wp_strip_all_tags($content); ?>
        <? esc_html($content); //第2 ?>
        <br>
        <?php comments_template(); ?>
      </article>

</div>

<?php get_footer(); ?>