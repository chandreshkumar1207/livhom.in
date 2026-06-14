<!doctype html>
<html lang="zxx">
<?php $cohous_redux_demo = get_option('redux_demo'); ?>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php if ( ! function_exists( 'has_site_icon' ) || ! has_site_icon() ) { ?>
        <?php if(isset($cohous_redux_demo['favicon']['url'])){?>
            <link rel="shortcut icon" href="<?php echo esc_url($cohous_redux_demo['favicon']['url']); ?>">
        <?php }?>
    <?php }?>
    <?php wp_head(); ?> 
</head>
<body <?php body_class(' bg-init '); ?>>
<!--[if lt IE 8]>
<p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
<![endif]-->
<!-- < NAVIGATION WITH BACKGROUND COLOR NAVBAR >............................................ -->
<!-- removed navbar-toggleable-md because responsive issues. Find out why ..... -->
<!-- start page-wrapper -->

    <!-- preloader -->
    <div id="preloader">
    <div class="loader">
        <div class="spinner"></div>
    </div>
    </div>
    <!-- preloader -->

    <!-- container-wrapper -->
    <div class="content-wrapper animsition-overlay">
    <!-- bgblock -->
    <div id="bgblock"></div>
      
    <header class="init"><!-- header -->
      <!-- nav -->
      <div class="navbar-default-white navbar-fixed-top">
        <div class="container-fluid"><!-- container -->
            <!-- row -->  
            <div class="row p-3-vh">
                <!-- logo --> 
                <?php if(isset($cohous_redux_demo['logo']['url']) && $cohous_redux_demo['logo']['url'] != ''){?> 
                <a class="logo centered"  href="<?php echo esc_url(home_url('/')); ?>">
                <img class="h-100 init" alt="logo" src="<?php echo esc_url($cohous_redux_demo['logo']['url']); ?>">
                <img class="h-100 show" alt="logo" src="<?php echo esc_url($cohous_redux_demo['logo']['url']); ?>">
                </a> 
                <?php }else{?>
                <a class="logo centered"  href="<?php echo esc_url(home_url('/')); ?>">
                <img class="h-100 init" alt="logo" src="<?php echo get_template_directory_uri();?>/img/logo.png">
                <img class="h-100 show" alt="logo" src="<?php echo get_template_directory_uri();?>/img/logo.png">
                </a> 
                <?php } ?> 
                <!-- logo end -->

                <!-- mainmenu start -->
                <div class="white menu-init" id="main-menu">
                <nav id="menu-center">
                  <?php 
                      wp_nav_menu( 
                          array( 
                              'theme_location' => 'primary',
                              'container' => '',
                              'menu_class' => '', 
                              'menu_id' => '',
                              'menu'            => '',
                              'container_class' => '',
                              'container_id'    => '',
                              'echo'            => true,
                               'fallback_cb'       => 'wp_bootstrap_navwalker::fallback',
                               'walker'            => new cohous_wp_bootstrap_navwalker(),
                              'before'          => '',
                              'after'           => '',
                              'link_before'     => '',
                              'link_after'      => '',
                              'items_wrap'      => '<ul class=" %2$s" id="mobile-menu-active" >%3$s</ul>',
                              'depth'           => 0,        
                          )
                      ); ?>
                </nav>
                </div><!-- mainmenu end -->

                <div class="menu-right centered">
                  <ul class="iconright">
                    <li>
                      <a class="c-search" href="#"><span class="ti-search"></span></a>
                      <ul class="shop search" id="s-search">
                        <li>
                          <form role="search" method="get" class="search-form form" action="#">
                            <label>
                                <input type="search" class="search-field" placeholder="Search..." value="" name="s" title="" />
                            </label>
                              <input type="submit" class="search-submit button" value="GO" />
                          </form>
                        </li>
                      </ul>
                    </li>
                    <li>
                      <div id="showside" class="d-none-mobile"><span class="ti-menu"></span></div>
                      <div id="showmobile"><span class="ti-menu"></span></div>
                    </li>
                  </ul>
                </div>

            </div>
            <!-- row end-->
        </div><!-- container end -->
      </div>
      <!-- nav -->
    </header>