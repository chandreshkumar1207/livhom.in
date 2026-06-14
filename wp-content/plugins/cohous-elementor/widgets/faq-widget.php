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
class BdevsFAQS extends \Elementor\Widget_Base {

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
		return 'bdevs-faq';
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
		return __( 'FAQS', 'bdevs-elementor' );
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
		return [ 'FAQS', 'carousel' ];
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
			'section_content_FAQS',
			[
				'label' => esc_html__( 'FAQS', 'bdevs-elementor' ),
			]	
		);
		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Chose Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_01'  => esc_html__( 'FAQS style 01 ', 'bdevs-elementor' ),
					'style_02' => esc_html__( 'FAQS style 02 ', 'bdevs-elementor' ),
				],
				'default'   => ['style_01'],
			]
		);
		$this->add_control(
			'subheading',
			[
				'label'       => __( 'Subheading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => __( 'Enter your sub heading', 'bdevs-elementor' ),
				'default'     => __( 'ABOUT SERVICES', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		

		$this->add_control(
			'heading',
			[
				'label'       => __( 'Heading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your heading', 'bdevs-elementor' ),
				'default'     => __( 'List of Our Services', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);		
		$this->add_control(
			'tabs',
			[
				'label' => esc_html__( 'FAQS', 'bdevs-elementor' ),
				'type' => Controls_Manager::REPEATER,
				'default' => [
					[
						'tab_title'   => esc_html__( 'FAQS', 'bdevs-elementor' ),
						'tab_content' => esc_html__( 'I am item content. Click edit button to change this text.', 'bdevs-elementor' ),
					]
				],
				'fields' => [
					[
						'name'        => 'title',
						'label'       => esc_html__( ' Title', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXT,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( ' How the interior design and how it work?' , 'bdevs-elementor' ),
						'label_block' => true,
					],				
					[
						'name'        => 'subtitle',
						'label'       => esc_html__( 'Subtitle Items', 'bdevs-elementor' ),
						'type'        => Controls_Manager::TEXTAREA,
						'dynamic'     => [ 'active' => true ],
						'default'     => esc_html__( 'Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor' , 'bdevs-elementor' ),
						'label_block' => true,
					],
					
				],
			]
		);
		$this->add_control(
			'image',
			[
				'label'       => esc_html__( 'Background Image', 'bdevs-elementor' ),
				'type'        => Controls_Manager::MEDIA,
				'dynamic'     => [ 'active' => true ],
				'label_block' => true,
				'description' => esc_html__( 'Upload Background Image', 'bdevs-elementor' ),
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
		extract($settings);
		?>
<?php if( $chose_style == 'style_02' ) { ?> 
<section class="no-top no-bottom bggray" aria-label="about">
 <div class="container-fluid">
   <div class="row">
     <div class="col-md-6">
       <div class="detailcontent">
       	<?php if (( '' !== $settings['subheading'] ) && ( $settings['show_subheading'] )) : ?>
         <div class="subheading"><?php echo wp_kses_post($settings['subheading']); ?></div>
         <?php endif; ?>
         <?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
         <div class="heading"><?php echo wp_kses_post($settings['heading']); ?></div>
         <?php endif; ?>

         <!-- accordion -->
         <div id="accordion" class="accordion">
            <div class="card mb-0">
            	<?php
	                $idd = 0;
	                foreach ( $settings['tabs'] as $item ) :
	                $idd++;
	            ?>
                <a class="card-header collapsed" data-toggle="collapse" href="#acc<?php echo esc_attr($idd); ?>">
                    <span class="card-title">
                        <?php echo wp_kses_post($item['title']); ?>
                    </span>
                </a>
                <div id="acc<?php echo esc_attr($idd); ?>" class="card-body collapse" data-parent="#accordion" >
                    <p><?php echo wp_kses_post($item['subtitle']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- accordion end -->
       </div>
     </div>
     <div class="col-md-6 p-0">
       <img src="<?php print esc_url($settings['image']['url']); ?>" class="imgbg-png pb-0" alt="imgabout">
     </div>
   </div>
 </div> 
</section>
<?php } else { ?>
<section class="no-top no-bottom bgblack" aria-label="about">
 <div class="container-fluid">
   <div class="row">
     <div class="col-md-6">
       <div class="detailcontent">
       	<?php if (( '' !== $settings['subheading'] ) && ( $settings['show_subheading'] )) : ?>
         <div class="subheading"><?php echo wp_kses_post($settings['subheading']); ?></div>
         <?php endif; ?>
         <?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
         <div class="heading"><?php echo wp_kses_post($settings['heading']); ?></div>
         <?php endif; ?>

         <!-- accordion -->
         <div id="accordion" class="accordion">
            <div class="card mb-0">
            	<?php
	                $idd = 0;
	                foreach ( $settings['tabs'] as $item ) :
	                $idd++;
	            ?>
                <a class="card-header collapsed" data-toggle="collapse" href="#acc<?php echo esc_attr($idd); ?>">
                    <span class="card-title">
                        <?php echo wp_kses_post($item['title']); ?>
                    </span>
                </a>
                <div id="acc<?php echo esc_attr($idd); ?>" class="card-body collapse" data-parent="#accordion" >
                    <p><?php echo wp_kses_post($item['subtitle']); ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <!-- accordion end -->
       </div>
     </div>
     <div class="col-md-6 p-0">
       <img src="<?php print esc_url($settings['image']['url']); ?>" class="imgbg-png pb-0" alt="imgabout">
     </div>
   </div>
 </div> 
</section>
<?php } ?>	
	<?php
	}

}
