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
class BdevsGallery extends \Elementor\Widget_Base {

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
		return 'bdevs-Gallery';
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
		return __( 'Gallery', 'bdevs-elementor' );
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
		return [ 'Gallery', 'carousel' ];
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
			'section_content_Gallery',
			[
				'label' => esc_html__( 'Gallery', 'bdevs-elementor' ),
			]	
		);

		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Gallery Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'default' => [
					[
						'tab_title'   => esc_html__( 'Gallery #1', 'bdevs-elementor' ),
						'tab_content' => esc_html__( 'I am item content. Click edit button to change this text.', 'bdevs-elementor' ),
					]
				],
				'fields' => [
					[
						'name'    => 'image',
						'label'   => esc_html__( 'Gallery Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => __( '', 'bdevs-elementor' ),
					],
					
					
				],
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
				'default'      => 'left',
			]
		);

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display();
		extract($settings);
		?>  
<section class="no-padding" aria-label="gallery">
  <div class="container-fluid">
    <div class="row">
      <div class="col-12 p-0">
        <div id="w-gallery-column" class="w-gallery-container">
        	<?php
	    	$idd = 0;
	    	foreach ( $settings['tabs'] as $item ) :
	    	$idd++; ?>
            <a class="w-gallery no-border" href="<?php print esc_url($item['image']['url']); ?>">
                <img src="<?php print esc_url($item['image']['url']); ?>" alt="" class="w-gallery-image">
                  <div class="content-gallery">
                    <span class="ti-plus"></span>
                  </div>
                </a>

            <?php endforeach; ?>

          </div>
      </div>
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
