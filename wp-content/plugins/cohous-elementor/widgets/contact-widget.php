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
class BdevsContact extends \Elementor\Widget_Base {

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
		return 'bdevs-contact';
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
		return __( 'Contact Form', 'bdevs-elementor' );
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
		return [ 'contact ' ];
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
			'section_content_contact',
			[
				'label' => esc_html__( 'Contact ', 'bdevs-elementor' ),
			]	
		);
		$this->add_control(
			'heading',
			[
				'label'       => __( 'Heading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Enter your heading', 'bdevs-elementor' ),
				'default'     => __( 'Talk with our expert designers', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);	
		$this->add_control(
			'desc',
			[
				'label'       => __( 'Description', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => __( 'Description', 'bdevs-elementor' ),
				'default'     => __( 'Vestibulum volutpat, lacus a ultrices sagittis, mi neque euismod dui, eu pulvinar nunc sapien ornare nisl. <br>Phasellus pede arcu, dapibus eu, fermentum et, dapibus sed, urna.', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'title',
			[
				'label'       => __( 'Title', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Title', 'bdevs-elementor' ),
				'default'     => __( 'Our Office', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'address',
			[
				'label'       => __( 'Address', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Address', 'bdevs-elementor' ),
				'default'     => __( '70 Washington Square South New York, NY 10012, United States', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'mail',
			[
				'label'       => __( 'Mail', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Mail', 'bdevs-elementor' ),
				'default'     => __( 'contact_info@homekins.com', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'phone',
			[
				'label'       => __( 'Phone', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Phone', 'bdevs-elementor' ),
				'default'     => __( '+92 423 567 7', 'bdevs-elementor' ),
				'label_block' => true,
			]
		);
		$this->add_control(
			'contact_form',
			[
				'label'       => esc_html__( 'Contact Form', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Contact Form', 'bdevs-elementor' ),
				'default'     => __( '[contact-form-7 id="99" title="Contact Us"]', 'bdevs-elementor' ),
				'label_block' => true,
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
			'show_heading',
			[
				'label'   => esc_html__( 'Show Heading', 'bdevs-elementor' ),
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
			'show_title',
			[
				'label'   => esc_html__( 'Show Title', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_control(
			'show_address',
			[
				'label'   => esc_html__( 'Show address', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_control(
			'show_mail',
			[
				'label'   => esc_html__( 'Show Mail', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);
		$this->add_control(
			'show_phone',
			[
				'label'   => esc_html__( 'Show Phone', 'bdevs-elementor' ),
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
<section aria-label="contact">
        <div class="container-fluid">
        <div class="row p-3-vh">

         <div class="col-md-6">
            <div class="text-side">
            <?php if (( '' !== $settings['heading'] ) && ( $settings['show_heading'] )) : ?>
              <h3 class="heading"><?php echo wp_kses_post($settings['heading']); ?></h3>
              <?php endif; ?>
              <?php if (( '' !== $settings['desc'] ) && ( $settings['show_desc'] )) : ?>
              <p><?php echo wp_kses_post($settings['desc']); ?></p>
              <?php endif; ?>
              <div class="address">
              	<?php if (( '' !== $settings['title'] ) && ( $settings['show_title'] )) : ?>
                  <div class="heading"><?php echo wp_kses_post($settings['title']); ?></div>
                  <?php endif; ?>
                  <?php if (( '' !== $settings['address'] ) && ( $settings['show_address'] )) : ?>
                  <div class="list">
                    <i class="fa fa-map-marker"></i>
                    <?php echo wp_kses_post($settings['address']); ?>
                  </div>
                  <?php endif; ?>
                  <?php if (( '' !== $settings['mail'] ) && ( $settings['show_mail'] )) : ?>
                  <div class="list">
                    <i class="fa fa-envelope-o"></i>
                    <a href="mailto: <?php echo wp_kses_post($settings['mail']); ?>" target="_blank" rel="noopener noreferrer"> <?php echo wp_kses_post($settings['mail']); ?></a>
                  </div>
                  <?php endif; ?>
                  <?php if (( '' !== $settings['phone'] ) && ( $settings['show_phone'] )) : ?>
                  <div class="list">
                    <i class="fa fa-phone"></i><?php echo wp_kses_post($settings['phone']); ?>
                  </div>
                  <?php endif; ?>
              </div>
            </div>
         </div>
          
            <div class="col-md-6">
                  <?php echo do_shortcode($settings['contact_form']);?>
            </div>
        </div>
        </div>
      </section>
	<?php
	}
}