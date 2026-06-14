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
class BdevsTestimonial extends \Elementor\Widget_Base {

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
		return 'bdevs-testimonial';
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
		return __( 'Testimonial', 'bdevs-elementor' );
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
		return 'eicon-favorite';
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
		return [ 'testimonial' ];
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
			'section_content_testimonial',
			[
				'label' => esc_html__( 'Testimonial', 'bdevs-elementor' ),
			]	
		);
		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Chose Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_01'  => esc_html__( 'Testimonial style 01 ', 'bdevs-elementor' ),
					'style_02' => esc_html__( 'Testimonial style 02 ', 'bdevs-elementor' ),
				],
				'default'   => ['style_01'],
			]
		);
		$this->add_control(
			'subheading',
			[
				'label'       => __( 'Subheading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your sub heading', 'bdevs-elementor' ),
				'default'     => __( 'TESTIMONIALS', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		

		$this->add_control(
			'heading',
			[
				'label'       => __( 'Heading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your heading', 'bdevs-elementor' ),
				'default'     => __( 'What People Say', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		
		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Testimonial Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'default' => [
					[
						'tab_title'   => esc_html__( 'Slide #1', 'bdevs-elementor' ),
						'tab_content' => esc_html__( 'I am item content. Click edit button to change this text.', 'bdevs-elementor' ),
					]
				],
				'fields' => [	
					[
						'name'        => 'desc',
						'label'       => esc_html__( 'Description', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'You will never fake 
                the feeling of being in such 
                a place. The live minimalism base 
                on the natural materials & 
                alive unprocessed.' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'    => 'image',
						'label'   => esc_html__( 'Image Author', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => __( '', 'bdevs-elementor' ),
					],	
					[
						'name'        => 'name',
						'label'       => esc_html__( 'Name', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Paul Rombes' , 'bdevs-elementor' ),
						'label_block' => true,
					],				
					[
						'name'        => 'job',
						'label'       => esc_html__( 'Job', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Our Client' , 'bdevs-elementor' ),
						'label_block' => true,
					],
						
				],
			]
		);
		

		$this->end_controls_section();

		/** 
		*	Layout section 
		**/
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
		$this->add_control(
			'show_desc',
			[
				'label'   => esc_html__( 'Show Description', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);


		$this->add_control(
			'show_image',
			[
				'label'   => esc_html__( 'Show Image', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_control(
			'show_name',
			[
				'label'   => esc_html__( 'Show Name', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_control(
			'show_job',
			[
				'label'   => esc_html__( 'Show Job', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings);
	?> 
<?php if( $chose_style == 'style_02' ) { ?>
<section class="bgblack" aria-label="testimony">
 <div class="container-fluid">
   <div class="row p-3-vh">
    <div class="col-12 centered mb-5">
      <div class="detailcontent text-center p-0">
        <?php if (( '' !== $settings['subheading'] ) && ( $settings['show_subheading'] )) : ?>
         <div class="subheading"><?php echo wp_kses_post($settings['subheading']); ?></div>
        <?php endif; ?>
        <?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
         <div class="heading"><?php echo wp_kses_post($settings['heading']); ?></div>
        <?php endif; ?>
       </div>
    </div>
    <div class="col-12">
      <div id="owl-testimony" class="owl-carousel owl-theme">
        <?php
	    	$idd = 0;
	    	foreach ( $settings['tabs'] as $item ) :
	    	$idd++;
	    ?>
        <div class='item'>
          <div class="content-testy">
          	<?php if (( '' !== $item['desc'] ) && ( $settings['show_desc'] )) : ?>
            <div class="testy-text">
              <span><?php echo wp_kses_post($item['desc']); ?>
              </span>
            </div>
            <?php endif; ?>
            <div class="user">
            <?php if (( '' !== $item['image'] ) && ( $settings['show_image'] )) : ?>
              <div class="img">
                <img src="<?php print esc_url($item['image']['url']); ?>" alt="imgtesty">
              </div>
            <?php endif; ?>
            <?php if (( '' !== $item['name'] ) && ( $settings['show_name'] )) : ?>
              <div class="name">
                <?php echo wp_kses_post($item['name']); ?>
              </div>
            <?php endif; ?>
           	<?php if (( '' !== $item['job'] ) && ( $settings['show_job'] )) : ?>
              <div class="title">
                <?php echo wp_kses_post($item['job']); ?>
              </div>
            <?php endif; ?>
            </div>
          </div>
        </div>

        <?php endforeach; ?>

        

      </div>
    </div>
    </div>
  </div>
</section>

<?php } else { ?>
<section aria-label="blog">
 <div class="container-fluid">
   <div class="row p-3-vh">
    <div class="col-12 centered mb-5">
      <div class="detailcontent text-center p-0">
      	<?php if (( '' !== $settings['subheading'] ) && ( $settings['show_subheading'] )) : ?>
         <div class="subheading"><?php echo wp_kses_post($settings['subheading']); ?></div>
        <?php endif; ?>
        <?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
         <div class="heading"><?php echo wp_kses_post($settings['heading']); ?></div>
        <?php endif; ?>
       </div>
    </div>
    <div class="col-12">
      <div id="owl-testimony" class="owl-carousel owl-theme">
      	<?php
	    	$idd = 0;
	    	foreach ( $settings['tabs'] as $item ) :
	    	$idd++;
	    ?>
        <div class='item'>
          <div class="content-testy">
          	<?php if (( '' !== $item['desc'] ) && ( $settings['show_desc'] )) : ?>
            <div class="testy-text">
              <span><?php echo wp_kses_post($item['desc']); ?>
              </span>
            </div>
            <?php endif; ?>
            <div class="user">
            <?php if (( '' !== $item['image'] ) && ( $settings['show_image'] )) : ?>
              <div class="img">
                <img src="<?php print esc_url($item['image']['url']); ?>" alt="imgtesty">
              </div>
            <?php endif; ?>
            <?php if (( '' !== $item['name'] ) && ( $settings['show_name'] )) : ?>
              <div class="name">
                <?php echo wp_kses_post($item['name']); ?>
              </div>
            <?php endif; ?>
           	<?php if (( '' !== $item['job'] ) && ( $settings['show_job'] )) : ?>
              <div class="title">
                <?php echo wp_kses_post($item['job']); ?>
              </div>
            <?php endif; ?>
            </div>
          </div>
        </div>

        <?php endforeach; ?>

      </div>
    </div>
    </div>
  </div>
</section>
<?php } ?>	
<?php if (is_admin()) { ?>
<script type="text/javascript">
    $("#owl-testimony").owlCarousel({
    margin:30,
    responsiveClass: true,
    dots : true,
    responsive:{
    0:{
        items:1,
        stagePadding: 0
    },
    500:{
        items:1,
        stagePadding: 0
    },
    600:{
        items:2,
        loop:false,
        stagePadding: 0
    },
    800:{
        items:2,
        loop:false,
        stagePadding: 0
    },
    1024:{
        items:3,
        loop:false,
        stagePadding: 0
     }
    },
    nav:false,
    navText : ['<i class="fa fa-chevron-left" aria-hidden="true"></i>','<i class="fa fa-chevron-right" aria-hidden="true"></i>']
    });
</script>
<?php }  ?>
	<?php
	}

}