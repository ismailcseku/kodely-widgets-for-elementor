<?php
namespace KodelyAddons\Widgets\ServiceBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) exit;

class Skin_Style8 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-service-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style8';
	}

	public function get_title() {
		return __( 'Skin Style8', 'kodely-widgets-for-elementor' );
	}

	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;

		$this->start_controls_section(
			'style8_icon_styling',
			[
				'label' => esc_html__( 'Icon', 'kodely-widgets-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'style8_icon_color',
			[
				'label' => esc_html__( 'Icon Color', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#1a1a1a',
				'selectors' => [
					'{{WRAPPER}} .service-block-style8 .image-box .icon' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style8_icon_bg_color',
			[
				'label' => esc_html__( 'Icon Background', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .service-block-style8 .image-box .icon' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function render() {
		$settings = $this->parent->get_settings_for_display();
		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style( 'service-block-style8', KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/service-block/service-block-style8' . $direction_suffix . '.css', array(), KODELY_WIDGETS_VERSION );
		wp_enqueue_script(
			'tm-service-block-style8-script',
			KODELY_WIDGETS_ASSETS_URI . '/js/widgets/service-block-style8.js',
			kodely_widgets_frontend_script_deps(),
			KODELY_WIDGETS_VERSION,
			true
		);
		$classes = array();
		if ( ! empty( $settings['animate_icon_on_hover'] ) ) {
			$classes[] = 'animate-hover animate-icon-' . $settings['animate_icon_on_hover'];
		}
		$settings['classes'] = $classes;
		$settings['icon_classes'] = array();

		$settings['holder_id'] = \kodely_widgets_get_isotope_holder_ID( 'service-block' );
		$settings['settings'] = $settings;
		$html = kodely_widgets_get_shortcode_template_part( 'service', $settings['display_type'], 'service-block/tpl', $settings, true );
		\kodely_widgets_print_html( $html );
	}
}
