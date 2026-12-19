<?php
namespace KodelyAddons\Widgets\FeaturesBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) exit;

class Skin_Style14 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-features-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style14';
	}

	public function get_title() {
		return __( 'Skin Style14', 'kodely-widgets-for-elementor' );
	}

	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;

		$this->start_controls_section(
			'style14_card_styling',
			[
				'label' => esc_html__( 'Card', 'kodely-widgets-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'style14_card_bg_color',
			[
				'label' => esc_html__( 'Background Color', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#eef5f3',
				'selectors' => [
					'{{WRAPPER}} .features-block-style14 .inner' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style14_title_color',
			[
				'label' => esc_html__( 'Title Color', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .features-block-style14 .features-title' => 'color: {{VALUE}};',
					'{{WRAPPER}} .features-block-style14 .features-title a' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			'style14_read_more_color',
			[
				'label' => esc_html__( 'Read More Color', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .features-block-style14 .btn-view-details .btn-plain-text-with-arrow-right' => 'color: {{VALUE}} !important;',
					'{{WRAPPER}} .features-block-style14 .btn-view-details .btn-plain-text-with-arrow-right:after' => 'color: {{VALUE}} !important;',
				],
			]
		);
		$this->end_controls_section();
	}

	public function render() {
		$settings = $this->parent->get_settings_for_display();
		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style( 'tm-features-block-style14', KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/features-block/features-block-style14' . $direction_suffix . '.css', array(), KODELY_WIDGETS_VERSION );

		$classes = array();
		if ( ! empty( $settings['animate_icon_on_hover'] ) ) {
			$classes[] = 'animate-hover animate-icon-' . $settings['animate_icon_on_hover'];
		}
		$settings['classes'] = $classes;
		$settings['icon_classes'] = array();

		$settings['holder_id'] = \kodely_widgets_get_isotope_holder_ID( 'features-block' );
		$settings['settings'] = $settings;
		$html = kodely_widgets_get_shortcode_template_part( 'features', $settings['display_type'], 'features-block/tpl', $settings, true );
		\kodely_widgets_print_html( $html );
	}
}
