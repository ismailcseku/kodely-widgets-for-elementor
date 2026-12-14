<?php
namespace KodelyAddons\Widgets\WorkingBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Skin_Style1 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-working-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style1';
	}


	public function get_title() {
		return __( 'Skin Style1', 'kodely-widgets-for-elementor' );
	}


	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;

		$this->start_controls_section(
			'style1_card_styling',
			[
				'label' => esc_html__( 'Card Hover', 'kodely-widgets-for-elementor' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_control(
			'style1_hover_bg_color',
			[
				'label' => esc_html__( 'Hover Background', 'kodely-widgets-for-elementor' ),
				'type' => \Elementor\Controls_Manager::COLOR,
				'default' => '#ecf9ed',
				'selectors' => [
					'{{WRAPPER}} .working-block-style1 .inner-block:before' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->end_controls_section();
	}

	public function render() {
		$settings = $this->parent->get_settings_for_display();

		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style( 'tm-working-block-style1', KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/working-block/working-block-style1' . $direction_suffix . '.css' );
		wp_register_script( 'tm-working-block-style1', KODELY_WIDGETS_ASSETS_URI . '/js/widgets/working-block-style1.js', array( 'jquery' ), KODELY_WIDGETS_VERSION, true );
		wp_enqueue_script( 'tm-working-block-style1' );

		if( $settings['animate_icon_on_hover'] ) {
			$classes[] = 'animate-hover animate-icon-'.$settings['animate_icon_on_hover'];
		}

		//icon classes
		$icon_classes = array();
		$settings['icon_classes'] = $icon_classes;

		//icon classes
		$icon_classes = array();
		$settings['icon_classes'] = $icon_classes;

		$settings['holder_id'] = kodely_widgets_get_isotope_holder_ID('working-block');

		$settings['settings'] = $settings;

		//Produce HTML version by using the parameters (filename, variation, folder name, parameters, shortcode_ob_start)
		$html = \kodely_widgets_get_shortcode_template_part( 'working-block', $settings['display_type'], 'working-block/tpl', $settings, true );

		\kodely_widgets_print_html( $html );
	}
}