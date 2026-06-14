<?php
   $cohous_redux_demo = get_option('redux_demo');
   get_header(); 
?>
<?php 
    while (have_posts()): the_post();
?>
<?php if(isset($cohous_redux_demo['blog_single_image']['url']) && $cohous_redux_demo['blog_single_image']['url'] != ''){?> 
<section class="breadcumb" aria-label="breadcumb" style="background-image: url(<?php echo esc_attr($cohous_redux_demo['blog_single_image']);?>);">
<?php }else{?>
<section class="breadcumb" aria-label="breadcumb" style="background-image: url('<?php echo get_template_directory_uri();?>/img/breadcumb-blog.jpg');">
<?php } ?>
  <div class="container-fluid">
   <div class="row">
    <div class="col-12">
      <div class="main">
        <div class="bread">
          <div class="bread-title"><?php if(isset($cohous_redux_demo['blog_single_title'])){?>
                                <?php echo esc_attr($cohous_redux_demo['blog_single_title']);?>
                                <?php }else{?>
                                <?php echo esc_html__( 'Blog Single', 'cohous' ); } ?></div>
          <div class="bread-subtitle">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__( 'Home', 'cohous' );?></a> 
              <span class="spacebread"></span> 
            <span><?php if(isset($cohous_redux_demo['blog_single_title'])){?>
                                <?php echo esc_attr($cohous_redux_demo['blog_single_title']);?>
                                <?php }else{?>
                                <?php echo esc_html__( 'Blog Single', 'cohous' ); } ?></span>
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
      <div class="col-md-8 pr-md-4">
             <!-- article -->
            <article>
                <div class="blog-simple">
                    <?php if (get_post_thumbnail_id() !='')  { ?>
                      <img class="img-responsive" src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt="">
                      <?php }?>
                    <div class="blog-text">
                        <h2><a><?php the_title();?></a></h2>
                        <span class="user-post"><i class="ti-user"></i><?php the_author_posts_link(); ?></span>
                        <span class="date-post"><i class="ti-calendar"></i><?php the_time(get_option( 'date_format' ));?></span>
                        <span class="comment"><a href=""><i class="ti-comment"></i><?php comments_number( esc_html__('0', 'cohous'), esc_html__('1', 'cohous'), esc_html__('%', 'cohous') ); ?></a></span>
                        <?php the_content(); ?>
                        <?php wp_link_pages( array(
                            'before'      => '<div class="page-links">' . esc_html__( 'Pages:', 'cohous' ),
                            'after'       => '</div>',
                            'link_before' => '<p class="page-number">',
                            'link_after'  => '</p>',
                        ) ); ?>
                      
                    </div> 
                </div>
            </article>
             <!-- article end -->

             <!-- comment blog -->
             <div id="blog-comment">
                <?php comments_template();?>
             </div>
             <!-- comment blog end -->
             
          </div>
          <!-- left content end -->
    
    <!-- right content -->
    <div class="col-md-4">
        <aside>
            <!-- widget -->
            <?php get_sidebar();?>
            <!-- widget end -->
        </aside>
    </div>
    <!-- right content end -->
    </div>
  </div>
</section>
<?php endwhile; ?>
<?php
    get_footer();
?>

