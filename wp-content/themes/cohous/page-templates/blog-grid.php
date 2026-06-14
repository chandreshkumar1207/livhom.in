<?php

/*

 * Template Name: Blog Grid

 * Description: A Page Template with a Page Builder design.

 */

$cohous_redux_demo = get_option('redux_demo');

get_header(); ?>

<?php if(isset($cohous_redux_demo['blog_image']['url']) && $cohous_redux_demo['blog_image']['url'] != ''){?> 

<section class="page-title-area" style="background-image: url(<?php echo esc_url($cohous_redux_demo['blog_image']['url']);?>);">

<?php }else{?>

<section class="page-title-area" style="background-image: url(<?php echo get_template_directory_uri();?>/assets/img/bg/page-title-bg1.jpg);">

<?php } ?> 

    <div class="container">

        <div class="row align-items-center">

            <div class="col-xl-5">

                <div class="page-title-wrapper">

                    <div class="page-title-inner">

                        <div class="page-title-inner-content theme-bg">

                            <div class="page-title">

                                <h1 class="main-page-title"><?php if(isset($cohous_redux_demo['blog_title'])){?>

                                    <?php echo htmlspecialchars_decode(esc_attr($cohous_redux_demo['blog_title']));?>

                                    <?php }else{?>

                                    <?php echo esc_html__( 'Blog', 'cohous' ); } ?></h1>

                            </div>

                            <ul class="breadcrumb-list">

                                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php echo esc_html__( 'Home', 'cohous' );?> <i class="far fa-chevron-right"></i></a></li>

                                <li><a href="#"><?php if(isset($cohous_redux_demo['blog_title'])){?>

                                    <?php echo htmlspecialchars_decode(esc_attr($cohous_redux_demo['blog_title']));?>

                                    <?php }else{?>

                                    <?php echo esc_html__( 'Blog', 'cohous' ); } ?></a></li>

                            </ul>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!--page-title-area end-->

<!--blog-area start-->

<section class="blog-area pt-130 pb-130">

    <div class="container">

        <div class="row mb-40">

            <?php $args = array(    

                'paged' => $paged,

                'post_type' => 'post',

                );

                $wp_query = new WP_Query($args);

                while (have_posts()): the_post(); 

                $image_blog_grid = get_post_meta(get_the_ID(),'_cmb_image_blog_grid', true);

            ?>

            <div class="col-xl-4 col-lg-4 col-md-6">

                <div class="blogs-03 mb-40">

                    <?php if ($image_blog_grid !='')  { ?>

                    <div class="blogs-03__thumb pos-rel mb-35">

                        <div class="blogs-03__thumb--img">
                            <a href="<?php the_permalink();?>">
                            <img src="<?php echo wp_get_attachment_url($image_blog_grid);?>" alt="">
                        </a>
                        </div>

                    </div>

                    <?php } ?>

                    <div class="blogs-03__content">

                        <div class="blogs-03__content--meta mb-15">

                            <span><i class="far fa-calendar-alt"></i> <?php the_time(get_option( 'date_format' ));?></span>

                            <span><i class="fal fa-comments"></i> <?php comments_number( esc_html__('0 Comments', 'cohous'), esc_html__('1 Comment', 'cohous'), esc_html__('% Comments', 'cohous') ); ?></span>

                        </div>

                        <h6 class="blog-title mb-15"><a href="<?php the_permalink();?>"><?php the_title(); ?> </a></h6>

                        <p class="mb-15"><?php if(isset($cohous_redux_demo['blog_excerpt'])){?>

                                    <?php echo esc_attr(cohous_excerpt2($cohous_redux_demo['blog_excerpt'])); ?>

                                    <?php }else{?>

                                    <?php echo esc_attr(cohous_excerpt2(20)); } ?></p>

                        <a href="<?php the_permalink();?>" class="more_btn3"><?php if(isset($cohous_redux_demo['read_more'])){?>

                                    <?php echo htmlspecialchars_decode(esc_attr($cohous_redux_demo['read_more']));?>

                                    <?php }else{?>

                                    <?php echo esc_html__( 'Read more', 'cohous' ); } ?> <i

                            class="fal fa-long-arrow-right"></i></a>

                    </div>

                </div>

            </div>

            <?php endwhile; ?>

        </div>

        <div class="row">

            <div class="col-xl-12">

                <nav aria-label="Page navigation">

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

                            echo str_replace( "<ul class='page-numbers'>", '<ul class="pagination justify-content-center">', $return );

                        }

                    ?>

                </nav>

            </div>

        </div>

    </div>

</section>

<!--blog-area end-->


    <?php

get_footer('3');

?>