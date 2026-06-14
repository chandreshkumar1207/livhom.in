<?php

   $cohous_redux_demo = get_option('redux_demo');

   get_header(); 

?>

<?php 

    while (have_posts()): the_post();

?>
<?php if(isset($cohous_redux_demo['services_single_image']['url']) && $cohous_redux_demo['services_single_image']['url'] != ''){?> 
<section class="breadcumb" aria-label="breadcumb" style="background-image: url(<?php echo esc_attr($cohous_redux_demo['services_single_image']);?>);">
<?php }else{?>
  <section class="breadcumb" aria-label="breadcumb" style="background-image: url('<?php echo get_template_directory_uri();?>/img/breadcumb-blog.jpg');">
<?php } ?>
  <div class="container-fluid">
   <div class="row">
    <div class="col-12">
      <div class="main">
        <div class="bread">
          <div class="bread-title"><?php the_title();?></div>
          <div class="bread-subtitle">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__( 'Home', 'cohous' );?></a> 
              <span class="spacebread"></span> 
            <span><?php if(isset($cohous_redux_demo['services_subtitle'])){?>
                                <?php echo esc_attr($cohous_redux_demo['services_subtitle']);?>
                                <?php }else{?>
                                <?php echo esc_html__( 'Services', 'cohous' ); } ?></span>
            <span class="spacebread"></span> 
            <span><?php the_title();?></span>
          </div>
        </div>
      </div>
    </div>
   </div>
 </div>
</section>
<!-- breadcumb end -->

      <!-- section -->
      <section aria-label="section">
        <div class="container-fluid">
          <div class='row p-3-vh'>
            <!-- left content -->
            <div class="col-md-3">
               <?php if ( is_active_sidebar( 'sidebar-2' ) ) : ?>
                <?php dynamic_sidebar( 'sidebar-2' ); ?>
                <?php endif; ?>
            </div>
            <!-- left content end -->
            
            <!-- right content -->
            <div class="col-md-9">
              <!-- detailcontent -->
              <div class="detailcontent p-0">
                 <div class="subheading"><?php the_title();?></div>
                 <?php the_content(); ?>
                    <?php wp_link_pages( array(
                        'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'cohous' ),
                        'after'       => '</div>',
                        'link_before' => '<p class="page-number">',
                        'link_after'  => '</p>',
                    ) ); ?>
                  <!-- owl img end -->
               </div>
               <!-- detailcontent end -->
               
              <!-- row end -->
            </div>
            <!-- right content end -->
          </div>
        </div>
       </section>
       <!-- section end -->

<!-- section cta -->

<?php endwhile; ?>
 <?php
    get_footer();
?>



