<?php
/**
 * The template for displaying 404 pages (Not Found)
 */
 $cohous_redux_demo = get_option('redux_demo');
get_header(); ?> 
<?php if(isset($cohous_redux_demo['error_image']['url']) && $cohous_redux_demo['error_image']['url'] != ''){?> 
<section class="page-title-area" style="background-image: url(<?php echo esc_attr($cohous_redux_demo['error_image']);?>);">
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
                                <h1 class="main-page-title"><?php if(isset($cohous_redux_demo['error'])){?>
                                <?php echo esc_attr($cohous_redux_demo['error']);?>
                                <?php }else{?>
                                <?php echo esc_html__( 'error', 'cohous' ); } ?></h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="error pt-130 pb-190">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="error-inner text-center">
                    <h1 class="error-title"><?php if(isset($cohous_redux_demo['404'])){?>
                <?php echo esc_attr($cohous_redux_demo['404']);?>
                <?php }else{?>
                <?php echo esc_html__( '404', 'cohous' );
                }
                ?></h1>
                    <h2 class="error-text"><?php if(isset($cohous_redux_demo['page_not_found'])){?>
                <?php echo esc_attr($cohous_redux_demo['page_not_found']);?>
                <?php }else{?>
                <?php echo esc_html__( 'Sorry, something went wrong!', 'cohous' );
                }
                ?></h2>
                    <p><?php if(isset($cohous_redux_demo['desc'])){?>
                <?php echo esc_attr($cohous_redux_demo['desc']);?>
                <?php }else{?>
                <?php echo esc_html__( 'This page is temporarily unavailable due to maintenance. We will back very soon thanks for your patien', 'cohous' );
                }
                ?></p>
                    <a class="cs-btn-one btn-md btn-primary-color" href="<?php echo esc_url(home_url('/')); ?>"><?php if(isset($cohous_redux_demo['home_page'])){?>
            <?php echo esc_attr($cohous_redux_demo['home_page']);?>
            <?php }else{?>
            <?php echo esc_html__( 'Return Home', 'cohous' );
            }
            ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer(); ?> 
