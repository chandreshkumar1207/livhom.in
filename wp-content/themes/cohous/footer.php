<?php $cohous_redux_demo = get_option('redux_demo');?> 
<footer>
  <div class="container-fluid">

    <div class="row p-3-vh">
        <div class="col-md-3">
            <?php if ( is_active_sidebar( 'footer-area-1' ) ) : ?>
                <?php dynamic_sidebar( 'footer-area-1' ); ?>
            <?php endif; ?>
        </div>
        <div class="col-md-3">
            <?php if ( is_active_sidebar( 'footer-area-2' ) ) : ?>
                <?php dynamic_sidebar( 'footer-area-2' ); ?>
            <?php endif; ?>
        </div>
      <div class="col-md-3">
        <?php if ( is_active_sidebar( 'footer-area-3' ) ) : ?>
            <?php dynamic_sidebar( 'footer-area-3' ); ?>
        <?php endif; ?>
      </div>
      <div class="col-md-3">
        <?php if ( is_active_sidebar( 'footer-area-4' ) ) : ?>
            <?php dynamic_sidebar( 'footer-area-4' ); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="row p-3-vh">
      <div class="col-12">
        <div class="subfooter">
          <div class="copyright">
            <?php if(isset($cohous_redux_demo['footer_text_copyright'])){?>
            <?php echo esc_attr($cohous_redux_demo['footer_text_copyright']);?>
            <?php }else{?>
            <?php echo esc_html__( 'Copyright©2022 Cohous All Rights Reserved.', 'cohous' ); } ?>
          </div>
          <a class="terms" href="<?php echo esc_attr($cohous_redux_demo['link_footer_terms']);?>">
            <?php if(isset($cohous_redux_demo['footer_terms'])){?>
            <?php echo esc_attr($cohous_redux_demo['footer_terms']);?>
            <?php }else{?>
            <?php echo esc_html__( 'Terms of use | Privacy Environmental Policy.', 'cohous' ); } ?>
          </a>
        </div>
      </div>
    </div>

 </div>
</footer>
</div>
    <div id="bgsidegalery"></div>
    <div id="sidegalery" class="init">
      <div class="sidebar">
        <div id="closesidegalery" class="cl-sidebar init">
          <div>
            <span class="ti-close"></span>
          </div>
        </div>
        <?php if ( is_active_sidebar( 'header-text' ) ) : ?>
            <?php dynamic_sidebar( 'header-text' ); ?>
        <?php endif; ?>
      </div>
    </div>
    <!-- sidegalery end -->

    <!-- ScrolltoTop -->
    <div id="totop" class="init">
      <i class="fa fa-chevron-up"></i>
    </div>  
<?php wp_footer(); ?>
</body>
</html>