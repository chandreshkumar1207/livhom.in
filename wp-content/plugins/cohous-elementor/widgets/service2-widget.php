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
class BdevsService2 extends \Elementor\Widget_Base {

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
		return 'bdevs-service2';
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
		return __( 'Service 2', 'bdevs-elementor' );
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
		return [ 'Service' ];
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
			'section_Service',
			[
				'label' => esc_html__( 'Service 2', 'bdevs-elementor' ),
			]	
		);
		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Chose Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_01'  => esc_html__( 'Service 2 style 01 ', 'bdevs-elementor' ),
					'style_02' => esc_html__( 'Service 2 style 02 ', 'bdevs-elementor' ),
				],
				'default'   => ['style_01'],
			]
		);
		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'Service Items', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'default' => [
				],
				'fields' => [
					[
						'name'    => 'image',
						'label'   => esc_html__( 'Background Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => __( '', 'bdevs-elementor' ),
					],
					[
						'name'    => 'image2',
						'label'   => esc_html__( 'Icon Image', 'bdevs-elementor' ),
						'type'    => Controls_Manager::MEDIA,
						'dynamic' => [ 'active' => true ],
						'default'     => __( '', 'bdevs-elementor' ),
					],
					[
						'name'        => 'title',
						'label'       => esc_html__( ' Title', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Architecture Design' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'        => 'desc',
						'label'       => esc_html__( 'desc', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'We will help you to get the result
            you dreamed of.' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'        => 'button',
						'label'       => esc_html__( 'Button', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'More Detail' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					[
						'name'        => 'link',
						'label'       => esc_html__( 'Link Button', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'https://shtheme.org/demosd/cohous/?services=design-planing' , 'bdevs-elementor' ),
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
				'default'      => 'left',
			]
		);
		$this->add_control(
			'show_title',
			[
				'label'   => esc_html__( 'Show Title', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);	
		$this->add_control(
			'show_desc',
			[
				'label'   => esc_html__( 'Show description', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);	
		$this->add_control(
			'show_button',
			[
				'label'   => esc_html__( 'Show Button', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);			
		

		$this->end_controls_section();

	}

	public function render() {
		$settings  = $this->get_settings_for_display();
		extract($settings);?> 
<?php if( $chose_style == 'style_02' ) { ?>
<section class="no-padding" aria-label="section">
 <div class="conntainer-fluid">
   <div class="row">
   	<?php
	$idd = 0;
	foreach ( $settings['tabs'] as $item ) :
	$idd++; ?>
     <div class="col-md-4 p-0">
       <div class="servcices">
         <div class="bgimg">
           <a href="<?php echo wp_kses_post($item['link']); ?>"><img src="<?php print esc_url($item['image']['url']); ?>" alt="#"/></a>
         </div>
         <div class="content">
           <div class="icon">
             <a href="<?php echo wp_kses_post($item['link']); ?>"><img src="<?php print esc_url($item['image2']['url']); ?>" alt="#"/></a>
           </div>
           <?php if (( '' !== $item['title'] ) && ( $settings['show_title'] )) : ?>
           <div class="heading">
             <a href="<?php echo wp_kses_post($item['link']); ?>"><?php echo wp_kses_post($item['title']); ?></a>
           </div>
           <?php endif; ?>
           <?php if (( '' !== $item['desc'] ) && ( $settings['show_desc'] )) : ?>
           <div class="textdetail autoheight">
            <?php echo wp_kses_post($item['desc']); ?>
           </div>
           <?php endif; ?>
           <?php if (( '' !== $item['button'] ) && ( $settings['show_button'] )) : ?>
           <div class="btn-content mt-3">
            <span class="shine"></span>
            <a href="<?php echo wp_kses_post($item['link']); ?>"><?php echo wp_kses_post($item['button']); ?></a>
          </div>
          <?php endif; ?>
         </div>
       </div>
     </div>
     <?php endforeach; ?>
   </div>
 </div> 
</section>
<?php } else { ?>

<section aria-label="section">
 <div class="conntainer-fluid">
   <div class="row p-3-vh">
   	<?php
	$idd = 0;
	foreach ( $settings['tabs'] as $item ) :
	$idd++; ?>
     <div class="col-md-4">
       <div class="servcices">
         <div class="bgimg">
           <a href="<?php echo wp_kses_post($item['link']); ?>"><img src="<?php print esc_url($item['image']['url']); ?>" alt="#"/></a>
         </div>
         <div class="content">
           <div class="icon">
             <a href="<?php echo wp_kses_post($item['link']); ?>"><img src="<?php print esc_url($item['image2']['url']); ?>" alt="#"/></a>
           </div>
           <?php if (( '' !== $item['title'] ) && ( $settings['show_title'] )) : ?>
           <div class="heading">
             <a href="<?php echo wp_kses_post($item['link']); ?>"><?php echo wp_kses_post($item['title']); ?></a>
           </div>
           <?php endif; ?>
           <?php if (( '' !== $item['desc'] ) && ( $settings['show_desc'] )) : ?>
           <div class="textdetail autoheight">
            <?php echo wp_kses_post($item['desc']); ?>
           </div>
           <?php endif; ?>
           <?php if (( '' !== $item['button'] ) && ( $settings['show_button'] )) : ?>
           <div class="btn-content mt-3">
            <span class="shine"></span>
            <a href="<?php echo wp_kses_post($item['link']); ?>"><?php echo wp_kses_post($item['button']); ?></a>
          </div>
          <?php endif; ?>
         </div>
       </div>
     </div>
     <?php endforeach; ?>
   </div>
 </div> 
</section>
<?php } ?>	




	<?php
	}
}