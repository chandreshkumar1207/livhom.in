<?php
/*
 * Template Name: Blog 
 * Description: A Page Template with a Page Builder design.
 */
     $cohous_redux_demo = get_option('redux_demo');
     get_header(); 
?>
<?php if(isset($cohous_redux_demo['blog_image']['url']) && $cohous_redux_demo['blog_image']['url'] != ''){?> 
<section class="breadcumb" aria-label="breadcumb" style="background-image: url('<?php echo esc_url($cohous_redux_demo['blog_image']['url']);?>');">
<?php }else{?>
<section class="breadcumb" aria-label="breadcumb" style="background-image: url('<?php echo get_template_directory_uri();?>/img/breadcumb-blog.jpg');">
<?php } ?> 
  <div class="container-fluid">
   <div class="row">
    <div class="col-12">
      <div class="main">
        <div class="bread">
          <div class="bread-title"><?php if(isset($cohous_redux_demo['blog_title'])){?>
                                    <?php echo esc_attr($cohous_redux_demo['blog_title']);?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Blog', 'cohous' ); } ?></div>
          <div class="bread-subtitle">
            <a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__( 'Home', 'cohous' );?></a>
              <span class="spacebread"></span> 
            <span><?php if(isset($cohous_redux_demo['blog_title'])){?>
                                    <?php echo esc_attr($cohous_redux_demo['blog_title']);?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'Blog', 'cohous' ); } ?></span>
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
        <?php $args = array(    
                'paged' => $paged,
                'post_type' => 'post',
                );
                $wp_query = new WP_Query($args);
                while (have_posts()): the_post();
                ?>
                <div class="blog-simple">
                    <?php if (get_post_thumbnail_id() !='')  { ?>
                    <a href="<?php the_permalink();?>"><img src="<?php echo wp_get_attachment_url(get_post_thumbnail_id());?>" alt=""></a>
                    <?php }?>
                    <div class="blog-text">
                        <h2><a href="<?php the_permalink();?>"><?php the_title();?></a></h2>
                        <div class="spanpost">
                            <span class="user-post"><i class="ti-user"></i><?php the_author_posts_link(); ?></span>
                            <span class="date-post"><i class="ti-calendar"></i><?php the_time(get_option( 'date_format' ));?></span>
                            <span class="comment"><a href=""><i class="ti-comment"></i><?php comments_number( esc_html__('0 Comments', 'cohous'), esc_html__('1 Comment', 'cohous'), esc_html__('% Comments', 'cohous') ); ?></a></span>
                        </div>
                        <p><?php if(isset($cohous_redux_demo['blog_excerpt'])){?>
                                    <?php echo esc_attr(cohous_excerpt($cohous_redux_demo['blog_excerpt'])); ?>
                                    <?php }else{?>
                                    <?php echo esc_attr(cohous_excerpt(50)); } ?></p>
                        <a class="btn-blog" href="<?php the_permalink();?>"><?php if(isset($cohous_redux_demo['read_more'])){?>
                                    <?php echo htmlspecialchars_decode(esc_attr($cohous_redux_demo['read_more']));?>
                                    <?php }else{?>
                                    <?php echo esc_html__( 'More Detail', 'cohous' ); } ?></a>
                    </div> 
                </div>

    <?php endwhile; ?>
                
    <!-- Smaller pagination -->
    <div class="blog-simple mb-md-0 mb-5">
        <?php 
            $pagination = array(
            'base'      => str_replace( 999999999, '%#%', get_pagenum_link( 999999999 ) ),
            'format'    => '',
            'prev_text' => wp_specialchars_decode(esc_html__( '<i class="fa fa-angle-left"></i>', 'cohous' ),ENT_QUOTES),
            'next_text' => wp_specialchars_decode(esc_html__( '<i class="fa fa-angle-right"></i>', 'cohous' ),ENT_QUOTES),
            'type'      => 'list',
            'end_size'    => 3,
            'mid_size'    => 3
            );
            if(paginate_links( $pagination ) != ''){
                $return =  paginate_links( $pagination );
                echo str_replace( "<ul class='page-numbers'>", '<ul class="pagination">', $return );
            }
        ?>
    </div>     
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

<?php
    get_footer();
?>