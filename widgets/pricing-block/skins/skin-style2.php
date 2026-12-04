<?php
namespace KodelyAddons\Widgets\PricingBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Skin_Style2 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-pricing-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style2';
	}


	public function get_title() {
		return __( 'Skin Style2', 'kodely-widgets-for-elementor' );
	}


	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;
	}

	public function render() {
		$settings = $this->parent->get_settings_for_display();


		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style( 'pricing-block-style2', KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/pricing-block/pricing-block-style2' . $direction_suffix . '.css' , array(), KODELY_WIDGETS_VERSION );

		wp_enqueue_script( 'tm-pricing-block-script', KODELY_WIDGETS_ASSETS_URI . '/js/widgets/pricing-block.js' , array( 'jquery' ), KODELY_WIDGETS_VERSION, true );

		if( $settings['animate_icon_on_hover'] ) {
			$classes[] = 'animate-icon-on-hover animate-icon-'.$settings['animate_icon_on_hover'];
		}

		//icon classes
		$icon_classes = array();
		$settings['icon_classes'] = $icon_classes;

		//button classes
		$settings['btn_classes'] = array( 'btn' );


		//icon classes
		$icon_classes = array();
		$settings['icon_classes'] = $icon_classes;

		$settings['holder_id'] = \kodely_widgets_get_isotope_holder_ID('pricing-block');

		$settings['settings'] = $settings;

		//Produce HTML version by using the parameters (filename, variation, folder name, parameters, shortcode_ob_start)
		$html = kodely_widgets_get_shortcode_template_part( 'pricing', $settings['display_type'], 'pricing-block/tpl', $settings, true );

		\kodely_widgets_print_html( $html );
	}
}