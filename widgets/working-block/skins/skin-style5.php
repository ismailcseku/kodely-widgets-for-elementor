<?php
namespace KodelyAddons\Widgets\WorkingBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Skin_Style5 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-working-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style5';
	}

	public function get_title() {
		return __( 'Skin Style5', 'kodely-widgets-for-elementor' );
	}

	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;

		$this->start_controls_section(
			'style5_counter_styling',
			[
				'label' => esc_html__( 'Counter', 'kodely-widgets-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'style5_counter_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'kodely-widgets-for-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .working-block-style5 .counter' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style5_counter_text_color',
			[
				'label' => esc_html__( 'Text Color', 'kodely-widgets-for-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .working-block-style5 .counter' => 'color: {{VALUE}};',
					'{{WRAPPER}} .working-block-style5 .counter span' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style5_counter_bg_color_hover',
			[
				'label' => esc_html__( 'Hover Background Color', 'kodely-widgets-for-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .working-block-style5 .inner-block:hover .counter:before' => 'background-color: {{VALUE}};',
					'{{WRAPPER}} .working-block-style5 .inner-block.active .counter:before' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style5_counter_text_color_hover',
			[
				'label' => esc_html__( 'Hover Text Color', 'kodely-widgets-for-elementor' ),
				'type'  => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .working-block-style5 .inner-block:hover .counter' => 'color: {{VALUE}};',
					'{{WRAPPER}} .working-block-style5 .inner-block:hover .counter span' => 'color: {{VALUE}};',
					'{{WRAPPER}} .working-block-style5 .inner-block.active .counter' => 'color: {{VALUE}};',
					'{{WRAPPER}} .working-block-style5 .inner-block.active .counter span' => 'color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function render() {
		$settings = $this->parent->get_settings_for_display();

		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style(
			'tm-working-block-style5',
			KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/working-block/working-block-style5' . $direction_suffix . '.css',
			array(),
			KODELY_WIDGETS_VERSION
		);

		$classes = array();
		if ( ! empty( $settings['animate_icon_on_hover'] ) ) {
			$classes[] = 'animate-hover animate-icon-' . $settings['animate_icon_on_hover'];
		}
		$settings['classes']      = $classes;
		$settings['icon_classes'] = array();
		$settings['holder_id']    = kodely_widgets_get_isotope_holder_ID( 'working-block' );
		$settings['settings']     = $settings;

		$html = \kodely_widgets_get_shortcode_template_part( 'working-block', $settings['display_type'], 'working-block/tpl', $settings, true );
		\kodely_widgets_print_html( $html );
	}
}
