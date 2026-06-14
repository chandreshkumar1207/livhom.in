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
class BdevsBlog extends \Elementor\Widget_Base {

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
		return 'bdevs-blog';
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
		return __( 'Blog', 'bdevs-elementor' );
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
		return 'eicon-post-content';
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
		return [ 'blog-post' ];
	}

	public function get_script_depends() {
		return [ 'bdevs-elementor'];
	}

	protected function _register_controls() {

		$this->start_controls_section(
			'section_content_blog',
			[
				'label' => esc_html__( 'Blog Post', 'bdevs-elementor' ),
			]
		);
		$this->add_control(
			'chose_style',
			[
				'label'     => esc_html__( 'Chose Style', 'bdevs-elementor' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'style_01'  => esc_html__( 'Blog style 01 ', 'bdevs-elementor' ),
					'style_02' => esc_html__( 'Blog style 02 ', 'bdevs-elementor' ),
				],
				'default'   => ['style_01'],
			]
		);
		$this->add_control(
			'heading',
			[
				'label'       => __( 'Heading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => __( 'Our News & Blog', 'bdevs-elementor' ),
			]
		);

		$this->add_control(
			'subheading',
			[
				'label'       => __( 'Subheading', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => __( 'Get Much More Update For Human Caring', 'bdevs-elementor' ),
			]
		);
		$this->add_control(
			'number',
			[
				'label'     => esc_html__( 'Post Count', 'bdevs-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '3',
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
		$this->add_control(
			'read_more',
			[
				'label'       => __( 'Button', 'bdevs-elementor' ),
				'type'        => Controls_Manager::TEXTAREA,
				'placeholder' => __( 'Read More', 'bdevs-elementor' ),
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
		$this->add_control(
			'show_read_more',
			[
				'label'   => esc_html__( 'Show button', 'bdevs-elementor' ),
				'type'    => Controls_Manager::SWITCHER,
				'default' => 'yes',
			]
		);	

		$this->end_controls_section();

	}

	public function render() {

		$settings  = $this->get_settings_for_display(); 
		extract($settings); ?>
<?php if( $chose_style == 'style_02' ) { ?>
<section class="bggray" aria-label="blog">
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


    <?php 
    $q = new \WP_Query(array(
        'post_type'     => 'post',
        'posts_per_page'=> $number,
        'orderby'       => $orderby,
        'order'         => $orderpost,
    ));
    $i = 0;
        while($q->have_posts()): $q->the_post();  
        $image_blog_home = get_post_meta(get_the_ID(),'_cmb_image_blog_home', true);
        $title_blog_home = get_post_meta(get_the_ID(),'_cmb_title_blog_home', true);
    $i++;
        ?>
    <div class="col-md-4">
      <div class="blogcolumn">
        <div class="imgtop">
          <a href="<?php the_permalink();?>"><img src="<?php echo wp_get_attachment_url($image_blog_home);?>" alt="" class="w-gallery-image"></a>
          <span class="tag">
            BATHROOM
          </span>
        </div>
        <div class="blogcont">
          <div class="date">
            <span><?php the_time(get_option( 'date_format' ));?></span> -----  <span><?php the_author_posts_link(); ?></span>
          </div>
          <div class="headingblog">
            <a href="<?php the_permalink();?>"><?php the_title();?></a>
          </div>
          <div class="descblog">
            <?php if(isset($cohous_redux_demo['blog_excerpt2'])){?>
            <?php echo esc_attr(cohous_excerpt2($cohous_redux_demo['blog_excerpt2'])); ?>
            <?php }else{?>
            <?php echo esc_attr(cohous_excerpt2(50)); } ?>
          </div>
          <?php if (( '' !== $settings['read_more'] ) && ( $settings['show_read_more'] )) : ?>
          <div class="btn-content m-0">
            <span class="shine"></span>
            <a href="<?php the_permalink();?>"><?php echo wp_kses_post($settings['read_more']); ?></a>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    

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


    <?php 
    $q = new \WP_Query(array(
        'post_type'     => 'post',
        'posts_per_page'=> $number,
        'orderby'       => $orderby,
        'order'         => $orderpost,
    ));
    $i = 0;
        while($q->have_posts()): $q->the_post();  
        $image_blog_home = get_post_meta(get_the_ID(),'_cmb_image_blog_home', true);
        $title_blog_home = get_post_meta(get_the_ID(),'_cmb_title_blog_home', true);
    $i++;
        ?>
    <div class="col-md-4">
      <div class="blogcolumn">
        <div class="imgtop">
          <a href="<?php the_permalink();?>"><img src="<?php echo wp_get_attachment_url($image_blog_home);?>" alt="" class="w-gallery-image"></a>
          <span class="tag">
            BATHROOM
          </span>
        </div>
        <div class="blogcont">
          <div class="date">
            <span><?php the_time(get_option( 'date_format' ));?></span> -----  <span><?php the_author_posts_link(); ?></span>
          </div>
          <div class="headingblog">
            <a href="<?php the_permalink();?>"><?php the_title();?></a>
          </div>
          <div class="descblog">
            <?php if(isset($cohous_redux_demo['blog_excerpt2'])){?>
            <?php echo esc_attr(cohous_excerpt2($cohous_redux_demo['blog_excerpt2'])); ?>
            <?php }else{?>
            <?php echo esc_attr(cohous_excerpt2(50)); } ?>
          </div>
          <?php if (( '' !== $settings['read_more'] ) && ( $settings['show_read_more'] )) : ?>
          <div class="btn-content m-0">
            <span class="shine"></span>
            <a href="<?php the_permalink();?>"><?php echo wp_kses_post($settings['read_more']); ?></a>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endwhile; ?>
    

    </div>
  </div>
</section>
<?php } ?>	
	<?php
	}
}