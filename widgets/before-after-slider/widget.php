<?php
namespace KodelyAddons\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

/**
 * Elementor Hello World
 *
 * Elementor widget for hello world.
 *
 * @since 1.0.0
 */
class TM_Elementor_Before_After_Slider extends Widget_Base {

	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );

		wp_register_style( 'twentytwenty', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/twentytwenty/twentytwenty.css', array(), '1.0.0' );
		wp_register_script( 'jquery-event-move', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/twentytwenty/jquery.event.move.js', array( 'jquery' ), '2.0.0', true );
		wp_register_script( 'jquery-twentytwenty', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/twentytwenty/jquery.twentytwenty.js', array( 'jquery', 'jquery-event-move' ), '1.0.0', true );
		wp_register_script( 'before-after-slider', KODELY_WIDGETS_ASSETS_URI . '/js/widgets/before-after-slider.js', array( 'jquery', 'jquery-twentytwenty' ), KODELY_WIDGETS_VERSION, true );
	}

	/**
	 * Retrieve the widget name.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'tm-ele-before-after-slider';
	}

	/**
	 * Retrieve the widget title.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Before After Slider', 'kodely-widgets-for-elementor' );
	}

	/**
	 * Retrieve the widget icon.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-image-before-after';
	}

	public function get_keywords() {
		return array( 'kodely', 'kodely widgets', 'before', 'after', 'compare' );
	}

	/**
	 * Retrieve the list of categories the widget belongs to.
	 *
	 * Used to determine where to display the widget in the editor.
	 *
	 * Note that currently Elementor supports only one category.
	 * When multiple categories passed, Elementor uses the first one.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'kodely-widgets-for-elementor' ];
	}

	/**
	 * Retrieve the list of scripts the widget depended on.
	 *
	 * Used to set scripts dependencies required to run the widget.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 *
	 * @return array Widget scripts dependencies.
	 */
	public function get_script_depends() {
		return array( 'kodely-widgets-for-elementor-js', 'jquery-event-move', 'jquery-twentytwenty', 'before-after-slider' );
	}

	public function get_style_depends() {
		return array( 'twentytwenty' );
	}

	/**
	 * Register the widget controls.
	 *
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function register_controls() {

		$this->start_controls_section(
			'general',
			[
				'label' => esc_html__( 'General', 'kodely-widgets-for-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$repeater = new \Elementor\Repeater();
		$repeater->add_control(
			'before_image',
			[
				'label' => esc_html__( "Before Image", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				"description" => esc_html__( "Upload the before image", 'kodely-widgets-for-elementor' ),
			]
		);
		$repeater->add_control(
			'after_image',
			[
				'label' => esc_html__( "After Image", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::MEDIA,
				"description" => esc_html__( "Upload the after image. Before and After image should have same dimension", 'kodely-widgets-for-elementor' ),
			]
		);
		$kodely_widgets_placeholder = array(
			'url' => Utils::get_placeholder_image_src(),
			'id'  => '',
		);
		$this->add_control(
			'slider_items_array',
			[
				'label' => esc_html__( "Slider Items", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::REPEATER,
				'fields' => $repeater->get_controls(),
				'default' => [
					[
						'before_image' => $kodely_widgets_placeholder,
						'after_image' => $kodely_widgets_placeholder,
					],
					[
						'before_image' => $kodely_widgets_placeholder,
						'after_image' => $kodely_widgets_placeholder,
					],
					[
						'before_image' => $kodely_widgets_placeholder,
						'after_image' => $kodely_widgets_placeholder,
					]
				],
			]
		);

		$this->add_control(
			'orientation',
			[
				'label' => esc_html__( "Orientation", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				"description" => esc_html__( "Orientation of the before and after images ('horizontal' or 'vertical')", 'kodely-widgets-for-elementor' ),
				'options' => [
					'horizontal'  => esc_html__( 'Horizontal', 'kodely-widgets-for-elementor' ),
					'vertical'  => esc_html__( 'Vertical', 'kodely-widgets-for-elementor' ),
				],
				'default' => 'horizontal',
			]
		);
		$this->add_control(
			'before_label',
			[
				'label' => esc_html__( "Custom Before Label", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( "Default custom before label: 'Before'", 'kodely-widgets-for-elementor' ),
				'default' => esc_html__( "Before", 'kodely-widgets-for-elementor' ),
			]
		);
		$this->add_control(
			'after_label',
			[
				'label' => esc_html__( "Custom After Label", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( "Default custom after label: 'After'", 'kodely-widgets-for-elementor' ),
				'default' => esc_html__( "After", 'kodely-widgets-for-elementor' ),
			]
		);
		$this->add_control(
			'default_offset_pct',
			[
				'label' => esc_html__( "Offset Percentage", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::TEXT,
				'description' => esc_html__( "How much of the before image is visible when the page loads(value must be between 0 to 1)", 'kodely-widgets-for-elementor' ),
				'default' => '0.5',
			]
		);
		$this->add_control(
			'no_overlay',
			[
				'label' => esc_html__( "No Overlay", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::SWITCHER,
				'label_on' => esc_html__( 'ON', 'kodely-widgets-for-elementor' ),
				'label_off' => esc_html__( 'OFF', 'kodely-widgets-for-elementor' ),
				'return_value' => 'yes',
				'default' => 'yes',
				'description' => esc_html__( "Do not show the overlay with before and after", 'kodely-widgets-for-elementor' ),
			]
		);
		$this->end_controls_section();




		$this->start_controls_section(
			'tm_display_settings',
			[
				'label' => esc_html__( 'Display Settings', 'kodely-widgets-for-elementor' ),
				'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
			]
		);
		$this->add_control(
			'display_type', [
				'label' => esc_html__( "Display Type", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'grid'  =>  esc_html__( 'Grid', 'kodely-widgets-for-elementor' ),
					'masonry' =>  esc_html__( 'Masonry', 'kodely-widgets-for-elementor' ),
					'carousel'  =>  esc_html__( 'Carousel/Slider', 'kodely-widgets-for-elementor' ),
					'basic'  =>  esc_html__( 'Basic', 'kodely-widgets-for-elementor' )
				],
				'default' => 'grid'
			]
		);
		$this->add_control(
			'columns', [
				'label' => esc_html__( "Columns Layout", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => [
					'1'  =>  '1',
					'2'  =>  '2',
					'3'  =>  '3',
					'4'  =>  '4',
					'5'  =>  '5',
					'6'  =>  '6',
				],
				'default' => '4',
				'condition' => [
					'display_type!' => array('carousel')
				]
			]
		);

		//responsive grid layout
		kodely_widgets_elementor_grid_responsive_columns($this);

		$this->add_control(
			'gutter',
			[
				'label' => esc_html__( "Gutter", 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::SELECT,
				'options' => kodely_widgets_isotope_gutter_list_elementor(),
				'default' => 'gutter-10',
				'condition' => [
					'display_type' => array('grid', 'masonry', 'masonry-tiles')
				]
			]
		);
		$this->end_controls_section();


		//Swiper Slider Options
		kodely_widgets_get_swiper_slider_arraylist( $this, 1, '', array('display_type' => array('carousel') ) );
		kodely_widgets_get_swiper_slider_nav_arraylist( $this, 1, '', array('display_type' => array('carousel') ) );
		kodely_widgets_get_swiper_slider_dots_arraylist( $this, 1, '', array('display_type' => array('carousel') ) );

	}

	/**
	 * Render the widget output on the frontend.
	 *
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since 1.0.0
	 *
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();

		//classes
		$classes = array();
		$settings['classes'] = $classes;


		$settings['holder_id'] = kodely_widgets_get_isotope_holder_ID('before-after-slider-block');

		$settings['settings'] = $settings;

		//Produce HTML version by using the parameters (filename, variation, folder name, parameters, shortcode_ob_start)
		$html = kodely_widgets_get_shortcode_template_part( 'slider', $settings['display_type'], 'before-after-slider/tpl', $settings, true );

		kodely_widgets_print_html( $html );
	}
}



