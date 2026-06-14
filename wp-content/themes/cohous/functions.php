<?php
$cohous_redux_demo = get_option('redux_demo');

//Custom fields:
require_once get_template_directory() . '/framework/wp_bootstrap_navwalker.php';
require_once get_template_directory() . '/framework/widget/recent-post.php';
require_once get_template_directory() . '/framework/class-ocdi-importer.php';
// require_once get_template_directory() . '/framework/widget/sidebar-services-menus.php';
//Theme Set up:
function cohous_theme_setup() {
    /*
     * This theme uses a custom image size for featured images, displayed on
     * "standard" posts and pages.
     */
  	add_theme_support( 'custom-header' ); 
  	add_theme_support( 'custom-background' );
    remove_filter('the_content', 'wpautop');
  	$lang = get_template_directory_uri() . '/languages';
    load_theme_textdomain('cohous', $lang);
    add_theme_support( 'post-thumbnails' );
    // Adds RSS feed links to <head> for posts and comments.
    add_theme_support( 'automatic-feed-links' );
    // Switches default core markup for search form, comment form, and comments
    // to output valid HTML5.
    add_theme_support( 'title-tag' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list' ) );
    // This theme uses wp_nav_menu() in one location.
  	register_nav_menus( array(
      'primary' =>  esc_html__( 'Primary Navigation Menu: Chosen menu in  pages ...', 'cohous' ),
  	) );
      // This theme uses its own gallery styles.
}
add_action( 'after_setup_theme', 'cohous_theme_setup' );
if ( ! isset( $content_width ) ) $content_width = 900;
function cohous_theme_scripts_styles() {
  	$cohous_redux_demo = get_option('redux_demo');
  	$protocol = is_ssl() ? 'https' : 'http';
    wp_enqueue_style( 'bootstrap', get_template_directory_uri().'/css/bootstrap.min.css');
    wp_enqueue_style( 'animsition', get_template_directory_uri().'/css/animsition.min.css');
    wp_enqueue_style( 'lightgallery', get_template_directory_uri().'/css/css/lightgallery.css');
    wp_enqueue_style( 'themify-icons', get_template_directory_uri().'/css/themify-icons.css');
    wp_enqueue_style( 'font-awesome', get_template_directory_uri().'/font-awesome/css/font-awesome.css');
    wp_enqueue_style( 'settings', get_template_directory_uri().'/rs-plugin/css/settings.css');
    wp_enqueue_style( 'rev-settings', get_template_directory_uri().'/css/rev-settings.css');
    wp_enqueue_style( 'owl-carousel', get_template_directory_uri().'/css/owl.carousel.css');
    wp_enqueue_style( 'owl-theme', get_template_directory_uri().'/css/owl.theme.css');
    wp_enqueue_style( 'animated-on3step', get_template_directory_uri().'/css/animated-on3step.css');
    wp_enqueue_style( 'cohous-style', get_template_directory_uri().'/css/style.css');
    wp_enqueue_style( 'cohous-queriesstyle', get_template_directory_uri().'/css/queriesstyle.css');
    wp_enqueue_style( 'cohous-css', get_stylesheet_uri(), array(), '2021-04-05' );
    if(isset($cohous_redux_demo['chosen-color']) && $cohous_redux_demo['chosen-color']==1){
    wp_enqueue_style( 'color', get_template_directory_uri().'/framework/color.php');
    }
  	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) )
    wp_enqueue_script( 'comment-reply' );
    //Javascript
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script('pluginson3step', get_template_directory_uri().'/js/pluginson3step.js',array(),false,true);
    wp_enqueue_script('bootstrap', get_template_directory_uri().'/js/bootstrap.min.js',array(),false,true);
    wp_enqueue_script('jquery-themepunch-tools', get_template_directory_uri().'/rs-plugin/js/jquery.themepunch.tools.min.js',array(),false,true);
    wp_enqueue_script('jquery-themepunch-revolution', get_template_directory_uri().'/rs-plugin/js/jquery.themepunch.revolution.min.js',array(),false,true);
    wp_enqueue_script('velocity', get_template_directory_uri().'/js/velocity.min.js',array(),false,true);
    wp_enqueue_script('lightgallery', get_template_directory_uri().'/js/lightgallery.js',array(),false,true);
    wp_enqueue_script('cohous-sticky', get_template_directory_uri().'/js/sticky.js',array(),false,true);
    wp_enqueue_script('cohous-on3step', get_template_directory_uri().'/js/on3step.js',array(),false,true);
    wp_enqueue_script('cohous-plugin-form', get_template_directory_uri().'/js/plugin-form.js',array(),false,true);
   
    wp_enqueue_script('cohous-main', get_template_directory_uri().'/assets/js/main.js',array(),false,true);
}
add_action( 'wp_enqueue_scripts', 'cohous_theme_scripts_styles' );
add_filter('style_loader_tag', 'myplugin_remove_type_attr', 10, 2);
add_filter('script_loader_tag', 'myplugin_remove_type_attr', 10, 2);

function myplugin_remove_type_attr($tag, $handle) {
    return preg_replace( "/type=['\"]text\/(javascript|css)['\"]/", '', $tag );
}
//Custom Excerpt Function
function cohous_do_shortcode($content) {
    global $shortcode_tags;
    if (empty($shortcode_tags) || !is_array($shortcode_tags))
        return $content;
    $pattern = get_shortcode_regex();
    return preg_replace_callback( "/$pattern/s", 'do_shortcode_tag', $content );
} 
// Widget Sidebar
function cohous_widgets_init() {
  	register_sidebar( array(
      'name'          => esc_html__( 'Primary Sidebar', 'cohous' ),
      'id'            => 'sidebar-1',        
  		'description'   => esc_html__( 'Appears in the sidebar section of the site.', 'cohous' ),        
  		'before_widget' => '<div class="widget %2$s" id="%1$s">',        
  		'after_widget'  => '</div>',        
  		'before_title'  => '<h4>',        
  		'after_title'   => '</h4><div class="devider-widget">
          </div>'
    ) );
    register_sidebar( array(
      'name'          => esc_html__( 'Sidebar Services', 'cohous' ),
      'id'            => 'sidebar-2',        
      'description'   => esc_html__( 'Appears in the sidebar section of the site.', 'cohous' ),        
      'before_widget' => '<div class="%2$s" id="%1$s">',        
      'after_widget'  => '</div>',        
      'before_title'  => '',        
      'after_title'   => ''
    ) );
   
    register_sidebar( array(
      'name'          => esc_html__( 'Header Text', 'cohous' ),
      'id'            => 'header-text',
      'description'   => esc_html__( 'Header Text', 'cohous' ),
      'before_widget' => '',
      'after_widget'  => '',
      'before_title'  => ' ',
      'after_title'   => ' ',
    ) );
    register_sidebar( array(
      'name'          => esc_html__( 'Footer One Widget', 'cohous' ),
      'id'            => 'footer-area-1',
      'description'   => esc_html__( 'Footer Widget that appears on the Footer.', 'cohous' ),
      'before_widget' => '',
      'after_widget'  => '',
      'before_title'  => ' ',
      'after_title'   => ' ',
    ) );
    register_sidebar( array(
      'name'          => esc_html__( 'Footer Two Widget', 'cohous' ),
      'id'            => 'footer-area-2',
      'description'   => esc_html__( 'Footer Widget that appears on the Footer.', 'cohous' ),
      'before_widget' => '<div id="%1$s">',
      'after_widget'  => '</div>',
      'before_title'  => ' ',
      'after_title'   => ' ',
    ) );
    register_sidebar( array(
      'name'          => esc_html__( 'Footer Three Widget', 'cohous' ),
      'id'            => 'footer-area-3',
      'description'   => esc_html__( 'Footer Widget that appears on the Footer.', 'cohous' ),
      'before_widget' => '<div id="%1$s">',
      'after_widget'  => '</div>',
      'before_title'  => ' ',
      'after_title'   => ' ',
    ) );
    register_sidebar( array(
      'name'          => esc_html__( 'Footer Four Widget', 'cohous' ),
      'id'            => 'footer-area-4',
      'description'   => esc_html__( 'Footer Widget that appears on the Footer.', 'cohous' ),
      'before_widget' => '<div id="%1$s">',
      'after_widget'  => '</div>',
      'before_title'  => ' ',
      'after_title'   => ' ',
    ) );
    
}
add_action( 'widgets_init', 'cohous_widgets_init' );
//function tag widgets
function cohous_tag_cloud_widget($args) {
  	$args['number'] = 0; //adding a 0 will display all tags
  	$args['largest'] = 18; //largest tag
  	$args['smallest'] = 11; //smallest tag
  	$args['unit'] = 'px'; //tag font unit
  	$args['format'] = 'list'; //ul with a class of wp-tag-cloud
  	$args['exclude'] = array(20, 80, 92); //exclude tags by ID
  	return $args;
}
add_filter( 'widget_tag_cloud_args', 'cohous_tag_cloud_widget' );
function cohous_excerpt() {
  $cohous_redux_demo = get_option('redux_demo');
  if(isset($cohous_redux_demo['blog_excerpt'])){
    $limit = $cohous_redux_demo['blog_excerpt'];
  }else{
    $limit = 50;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
function cohous_excerpt2() {
  $cohous_redux_demo = get_option('redux_demo');
  if(isset($cohous_redux_demo['blog_excerpt2'])){
    $limit = $cohous_redux_demo['blog_excerpt2'];
  }else{
    $limit = 20;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
function cohous_excerpt3() {
  $cohous_redux_demo = get_option('redux_demo');
  if(isset($cohous_redux_demo['services_excerpt'])){
    $limit = $cohous_redux_demo['services_excerpt'];
  }else{
    $limit = 17;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
function cohous_excerpt4() {
  $cohous_redux_demo = get_option('redux_demo');
  if(isset($cohous_redux_demo['stories_excerpt'])){
    $limit = $cohous_redux_demo['stories_excerpt'];
  }else{
    $limit = 9;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
function cohous_excerpt5() {
  $cohous_redux_demo = get_option('redux_demo');
  if(isset($cohous_redux_demo['event_excerpt'])){
    $limit = $cohous_redux_demo['event_excerpt'];
  }else{
    $limit = 6;
  }
  $excerpt = explode(' ', get_the_excerpt(), $limit);
  if (count($excerpt)>=$limit) {
    array_pop($excerpt);
    $excerpt = implode(" ",$excerpt).'...';
  } else {
    $excerpt = implode(" ",$excerpt);
  }
  $excerpt = preg_replace('`[[^]]*]`','',$excerpt);
  return $excerpt;
}
function cohous_search_form( $form ) {
    $form = '
        <form action="' . esc_url(home_url('/')) . '">
            <input type="text" class="s-input-home" name="s" required value="' . get_search_query() . '" placeholder="'.esc_attr__('Search…', 'cohous').'">
            <button class="btn-s-input" type="submit"><i class="fa fa-search"></i></button>
        </form>
	';
    return $form;
}
add_filter( 'get_search_form', 'cohous_search_form' );
function cohous_theme_comment($comment, $args, $depth) {
    //echo 's';
   $GLOBALS['comment'] = $comment; ?>
    <?php if(get_avatar($comment,$size='100' )!=''){?>
      <div class="avatar"><img alt="img" src="<?php echo get_template_directory_uri();?>/img/blog/avatar.jpg">
      </div>
      <div class="comment-info">
         <span class="c-name"><?php printf( get_comment_author_link()) ?></span>
         <span class="c-date"><?php the_time(get_option( 'date_format' ));?></span>
         <div class="comment-content entry clr"><?php comment_text() ?></div>
         <span class="c-reply"><?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?></span>
      </div>
      
  <?php }else{?>
      <div class="comment-info">
         <span class="c-name"><?php printf( get_comment_author_link()) ?></span>
         <span class="c-date"><?php the_time(get_option( 'date_format' ));?></span>
         <div class="comment-content entry clr"><?php comment_text() ?></div>
         <span class="c-reply"><?php comment_reply_link(array_merge( $args, array('depth' => $depth, 'max_depth' => $args['max_depth']))) ?></span>
      </div>
<?php }?>

<?php
}

/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1
 * @author     Thomas Griffin <thomasgriffinmedia.com>
 * @author     Gary Jones <gamajo.com>
 * @copyright  Copyright (c) 2014, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/thomasgriffin/TGM-Plugin-Activation
 */
/**
 * Include the TGM_Plugin_Activation class.
 */
require_once get_template_directory() . '/framework/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'cohous_theme_register_required_plugins' );
/**
 * Register the required plugins for this theme.
 *
 * In this example, we register two plugins - one included with the TGMPA library
 * and one from the .org repo.
 *
 * The variable passed to tgmpa_register_plugins() should be an array of plugin
 * arrays.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */
 
 
function cohous_theme_register_required_plugins() {
    /**
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */
    $plugins = array(
        // This is an example of how to include a plugin from the WordPress Plugin Repository.
      array(
            'name'      => esc_html__( 'One Click Demo Import', 'cohous' ),
            'slug'      => 'one-click-demo-import',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'Classic Editor', 'cohous' ),
            'slug'      => 'classic-editor',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'Classic Widgets', 'cohous' ),
            'slug'      => 'classic-widgets',
            'required'  => true,
        ),
      array(
            'name'      => esc_html__( 'Widget Importer & Exporter', 'cohous' ),
            'slug'      => 'widget-importer-&-exporter',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'Contact Form 7', 'cohous' ),
            'slug'      => 'contact-form-7',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'SVG Support', 'cohous' ),
            'slug'      => 'svg-support',
            'required'  => true,
        ), 
      array(
            'name'      => esc_html__( 'WP Maximum Execution Time Exceeded', 'cohous' ),
            'slug'      => 'wp-maximum-execution-time-exceeded',
            'required'  => true,
        ), 
      array(
            'name'                     => esc_html__( 'Elementor', 'cohous' ),
            'slug'                     => 'elementor',
            'required'                 => true,
        ),
      array(
            'name'                     => esc_html__( 'Cohous Common', 'cohous' ),
            'slug'                     => 'cohous-common',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/cohous-common.zip',
        ),
      array(
            'name'                     => esc_html__( 'Cohous Elementor', 'cohous' ),
            'slug'                     => 'cohous-elementor',
            'required'                 => true,
            'source'                   => get_template_directory() . '/framework/plugins/cohous-elementor.zip',
        ),
    );
    /**
     * Array of configuration settings. Amend each line as needed.
     * If you want the default strings to be available under your own theme domain,
     * leave the strings uncommented.
     * Some of the strings are added into a sprintf, so see the comments at the
     * end of each line for what each argument will be.
     */
    $config = array(
        'default_path' => '',                      // Default absolute path to pre-packaged plugins.
        'menu'         => 'tgmpa-install-plugins', // Menu slug.
        'has_notices'  => true,                    // Show admin notices or not.
        'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
        'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false,                   // Automatically activate plugins after installation or not.
        'message'      => '',                      // Message to output right before the plugins table.
        'strings'      => array(
            'page_title'                      => esc_html__( 'Install Required Plugins', 'cohous' ),
            'menu_title'                      => esc_html__( 'Install Plugins', 'cohous' ),
            'installing'                      => esc_html__( 'Installing Plugin: %s', 'cohous' ), // %s = plugin name.
            'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'cohous' ),
            'notice_can_install_required'     => _n_noop( 'This theme requires the following plugin: %1$s.', 'This theme requires the following plugins: %1$s.', 'cohous' ), // %1$s = plugin name(s).
            'notice_can_install_recommended'  => _n_noop( 'This theme recommends the following plugin: %1$s.', 'This theme recommends the following plugins: %1$s.', 'cohous' ), // %1$s = plugin name(s).
            'notice_cannot_install'           => _n_noop( 'Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'cohous' ), // %1$s = plugin name(s).
            'notice_can_activate_required'    => _n_noop( 'The following required plugin is currently inactive: %1$s.', 'The following required plugins are currently inactive: %1$s.', 'cohous' ), // %1$s = plugin name(s).
            'notice_can_activate_recommended' => _n_noop( 'The following recommended plugin is currently inactive: %1$s.', 'The following recommended plugins are currently inactive: %1$s.', 'cohous' ), // %1$s = plugin name(s).
            'notice_cannot_activate'          => _n_noop( 'Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'cohous' ), // %1$s = plugin name(s).
            'notice_ask_to_update'            => _n_noop( 'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'cohous' ), // %1$s = plugin name(s).
            'notice_cannot_update'            => _n_noop( 'Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'cohous' ), // %1$s = plugin name(s).
            'install_link'                    => _n_noop( 'Begin installing plugin', 'Begin installing plugins', 'cohous' ),
            'activate_link'                   => _n_noop( 'Begin activating plugin', 'Begin activating plugins', 'cohous' ),
            'return'                          => esc_html__( 'Return to Required Plugins Installer', 'cohous' ),
            'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'cohous' ),
            'complete'                        => esc_html__( 'All plugins installed and activated successfully. %s', 'cohous' ), // %s = dashboard link.
            'nag_type'                        => 'updated' // Determines admin notice type - can only be 'updated', 'update-nag' or 'error'.
        )
    );
    tgmpa( $plugins, $config );
}
?>