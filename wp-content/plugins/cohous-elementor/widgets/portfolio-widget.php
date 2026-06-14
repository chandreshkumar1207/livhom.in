<?php
namespace BdevsElementor\Widget;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Scheme_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

/**
 * Bdevs Elementor Widget.
 *
 * Elementor widget that inserts an embbedable content into the page, from any given URL.
 *
 * @since 1.0.0
 */
class BdevsPortfolio extends \Elementor\Widget_Base {

	/**
	 * Get widget name.
	 *
	 * Retrieve Bdevs Elementor widget name.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'bdevs-portfolio';
	}

	/**
	 * Get widget title.
	 *
	 * Retrieve Bdevs Elementor widget title.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return __( 'Portfolio', 'bdevs-elementor' );
	}

	/**
	 * Get widget icon.
	 *
	 * Retrieve Bdevs Slider widget icon.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-slideshow';
	}

	/**
	 * Get widget categories.
	 *
	 * Retrieve the list of categories the Bdevs Slider widget belongs to.
	 *
	 * @since 1.0.0
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'bdevs-elementor' ];
	}

	public function get_keywords() {
		return [ 'Portfolio', 'carousel' ];
	}

	public function get_script_depends() {
		return [ 'bdevs-elementor'];
	}

	// BDT Position
	protected function element_pack_position() {
	    $position_options = [
	        ''              => esc_html__('Default', 'bdevs-elementor'),
	        'top-left'      => esc_html__('Top Left', 'bdevs-elementor') ,
	        'top-center'    => esc_html__('Top Center', 'bdevs-elementor') ,
	        'top-right'     => esc_html__('Top Right', 'bdevs-elementor') ,
	        'center'        => esc_html__('Center', 'bdevs-elementor') ,
	        'center-left'   => esc_html__('Center Left', 'bdevs-elementor') ,
	        'center-right'  => esc_html__('Center Right', 'bdevs-elementor') ,
	        'bottom-left'   => esc_html__('Bottom Left', 'bdevs-elementor') ,
	        'bottom-center' => esc_html__('Bottom Center', 'bdevs-elementor') ,
	        'bottom-right'  => esc_html__('Bottom Right', 'bdevs-elementor') ,
	    ];

	    return $position_options;
	}

	protected function _register_controls() {
		$this->start_controls_section(
			'section_content_Portfolio',
			[
				'label' => esc_html__( 'Portfolio', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'subheading',
			[
				'label'       => __( 'Subheading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your sub heading', 'bdevs-elementor' ),
				'default'     => __( 'What We Offer', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		

		$this->add_control(
			'heading',
			[
				'label'       => __( 'Heading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your heading', 'bdevs-elementor' ),
				'default'     => __( 'We Take Care Senior Person Who Are Generally Alone', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		
		$this->add_control(
			'number',
			[
				'label'     => esc_html__( 'Post Count', 'bdevs-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '9',
			]
		);
		$this->add_control(
			'orderpost',
			[
				'label'     => esc_html__( 'Post Order', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'asc'  => esc_html__( 'ASC', 'bdevs-elementor' ),
					'desc' => esc_html__( 'DESC', 'bdevs-elementor' ),
				],
				'default'   => 'desc',
			]
		);

		$this->add_control(
			'orderby',
			[
				'label'     => esc_html__( 'Order By', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'date'  => esc_html__( 'Date', 'bdevs-elementor' ),
					'title' => esc_html__( 'Title', 'bdevs-elementor' ),
					'rand' => esc_html__( 'Random', 'bdevs-elementor' ),
				],
				'default'   => 'desc',
			]
		);

		$this->end_controls_section();
		
		$this->start_controls_section(
			'section_content_layout',
			[
				'label' => esc_html__( 'Layout', 'bdevs-elementor' ),
			]
		);

		$this->add_responsive_control(
			'align',
			[
				'label'   => esc_html__( 'Alignment', 'bdevs-elementor' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-right',
					],
					'justify' => [
						'title' => esc_html__( 'Justified', 'bdevs-elementor' ),
						'icon'  => 'fa fa-align-justify',
					],
				],
				'prefix_class' => 'elementor%s-align-',
				'description'  => 'Use align to match position',
				'default'      => 'center',
			]
		);

		$this->add_control(
			'show_heading',
			[
				'label'   => esc_html__( 'Show Heading', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);		

		$this->add_control(
			'show_subheading',
			[
				'label'   => esc_html__( 'Show Subheading', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		
		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		$q = new \WP_Query(array('posts_per_page' => $settings['number'],'post_type' => 'Services',  'orderby' => $settings['orderby'], 'order' => $settings['orderpost']));
		extract($settings);
		?>  
<section aria-label="works" id="Gallery">
    <div class="container-fluid">
     <div class="row p-3-vh">

      <div class="col-12 centered mb-3">
        <div class="detailcontent text-center p-0">
        	<?php if (( '' !== $settings['subheading'] ) && ( $settings['show_subheading'] )) : ?>
           	<div class="subheading"><?php echo wp_kses_post($settings['subheading']); ?></div>
           	<?php endif; ?>
           	<?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
           	<div class="heading"><?php echo wp_kses_post($settings['heading']); ?></div>
           	<?php endif; ?>
         </div>
      </div>

       <!-- filter project -->
       <div class="col-md-12 text-center">
        <ul id="filter-porto" class="d-block">
          <li class="filt-projects-w selected" data-project="*">All
          </li>
          	<?php
        	$b = 0;
        	$categories = get_terms('type');
        	foreach((array)$categories as $categorie){
        	
        	 	
        	 	$cat_name = $categorie->name;
                $cat_slug = $categorie->slug;
        	$b++;
        	?>
	        <li class="filt-projects-w" data-project=".<?php echo esc_attr($cat_slug);?>"><?php echo esc_attr($cat_name);?>
	          </li>
	        <?php } ?>
        </ul>
      </div>
      <!-- filter project end -->

  <!-- project -->
  <div class="col-md-12 mt-3 px-md-0">
        <div id="w-gallery-column" class="w-gallery-container">

        	<?php  
	      	while($q->have_posts()) : $q->the_post();      
	        $cates = get_the_terms(get_the_ID(),'type');
	        $cate_name = '';
	        $cate_slug = ''; 
	        foreach((array)$cates as $cate){
	            if(count($cates)>0){
	                $cate_name .= $cate->name.' ' ;
	                $cate_slug .= $cate->slug .' ';     
	            } 
        	} ?> 

            <?php $services_portfolio = get_post_meta(get_the_ID(),'_cmb_services_portfolio', true); ?> 
            <a class="w-gallery <?php echo esc_attr($cate_slug);?>" href="<?php echo wp_get_attachment_url($services_portfolio);?>">
                <img src="<?php echo wp_get_attachment_url($services_portfolio);?>" alt="" class="w-gallery-image">
                  <div class="content-gallery">
                    <span class="ti-plus"></span>
                  </div>
                </a>
            <?php endwhile;   ?>
            
        </div>
        </div>
        <!-- project end -->
        </div>
    </div>
</section>
<?php if (is_admin()) { ?>
<script type="text/javascript">
       var maingallcolumn = jQuery('#w-gallery-column');
    if (maingallcolumn.length) {
    var masonry = new Macy({
            container: '#w-gallery-column',
            trueOrder: false,
            waitForImages: false,
            margin: 0,
            columns: 3,
            breakAt: {
              1200: {
                columns: 3,
              },
              940: {
                columns: 2,
              },
              700: {
                columns: 1,
              },
              400: {
                columns: 1
              }
            }
          });

    } else {
       //nothing happen
    }

    // set mansory gallery column 4
    var maingallcolumn = jQuery('#w-gallery-column-4');
    if (maingallcolumn.length) {
    var masonry = new Macy({
            container: '#w-gallery-column-4',
            trueOrder: false,
            waitForImages: false,
            margin: 0,
            columns: 4,
            breakAt: {
              1200: {
                columns: 3,
              },
              940: {
                columns: 2,
              },
              700: {
                columns: 1,
              },
              400: {
                columns: 1
              }
            }
          });

    } else {
       //nothing happen
    }

    // projects width gallery
    var $Wcontainerpro = jQuery( '.w-gallery-container' );
    if ($Wcontainerpro.length) {
    $Wcontainerpro.isotope( {
        itemSelector: '.w-gallery',
        filter: '*'
    } );
    var $filterCount = $('.numimg');
    var iso = $Wcontainerpro.data('isotope');
    jQuery( '.filt-projects-w' ).on( 'click', function( e ) {
            e.preventDefault();
            var $this = jQuery( this );
            if ( $this.hasClass( 'selected' ) ) {
                return false;
            }
            var $optionSetpro = $this.parents();
            $optionSetpro.find( '.selected' ).removeClass( 'selected' );
            $this.addClass( 'selected' );           
            var selector = $( this ).attr( 'data-project' );
            $Wcontainerpro.isotope( { filter: selector, } );
            $Wcontainerpro.isotope({ filter: selector });
            updateFilterCount();
            return false;
        });
        function updateFilterCount() {
          $filterCount.text( iso.filteredItems.length );
        }
        updateFilterCount();

      // layout Isotope after each image loads
      $Wcontainerpro.imagesLoaded().progress( function() {
      $Wcontainerpro.isotope('layout');
      });
      // count 
      var numItems = $('.w-gallery').length;
      $('.numalbm').text(numItems); 

      } else {
       //nothing happen
    }

    // ligtgallery gallery
    var lGgall = jQuery('.w-gallery-container');
    if (lGgall.length) {
        $('.w-gallery-container').lightGallery({
            fullScreen: true,
            thumbnail: false
        }); 
    } else {
       //nothing happen
    }
    
</script>
<?php }  ?>
	<?php
	}

}
