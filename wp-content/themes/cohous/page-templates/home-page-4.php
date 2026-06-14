<?php

/*

 * Template Name: Home Page 4

 * Description: A Page Template with a Page Builder design.

 */

$cohous_redux_demo = get_option('redux_demo');

get_header(); ?>
<?php if (have_posts()){ ?>
  
    <?php while (have_posts()) : the_post()?>
      <?php the_content(); ?>
    <?php endwhile; ?>
  
  <?php }else {
    echo esc_html__( 'Page Canvas For Page Builder', 'betty' );
  }?>

    <?php

get_footer();

?>