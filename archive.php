<?php 
  get_header();

  $categoryList = get_the_category();
?>



<div class='wrap'>
    
        <h2>掲示板</h2>
        <?php
            $args = array(
            'posts_per_page'   => 10,
            'paged' => $paged,
            'post_type' => 'post',
            'category_name' => $categoryList[0]->name,
            );
            $datas = get_posts( $args );

            foreach ( $datas as $post ):
            setup_postdata( $post );
        ?>

            <article <?php post_class(); ?>>
                <strong><?php $title = get_the_title(); ?>
          <?= wp_strip_all_tags($title); ?></strong>
                
                <time datetime="<?php echo get_the_date( 'Y-m-d' ); ?>">
                  <?php echo get_the_date(); ?>
                  <?php the_time(); ?>
                </time>

                <p><?php the_content(); ?></p>
              
                <div class="">                 
                  <?php if ( is_user_logged_in() ) : ?>
                    <p class=""><a href="<?php the_permalink(); ?>">続きを読む</a>
                  <?php endif; ?>
                </div>
            </article>
        
        <?php endforeach; wp_reset_postdata(); ?>

        <?php the_posts_pagination(); ?>
    
</div>

<?php get_footer(); ?>
