<?php
namespace KodelyAddons\Widgets\CounterBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

class Skin_Style2 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-counter-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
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
		wp_enqueue_style( 'tm-counter-block-style2', KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/counter-block/counter-block-style2' . $direction_suffix . '.css' );

		wp_enqueue_script( 'tm-counter-block-script', KODELY_WIDGETS_ASSETS_URI . '/js/widgets/counter-block.js', array('jquery'), KODELY_WIDGETS_VERSION, true );

		//classes
		$classes = array();
		if ( $settings['animate_icon_on_hover'] ) {
			$classes[] = 'tm-animate-hover animate-icon-' . $settings['animate_icon_on_hover'];
		}
		if ( $settings['everything_centered_in_responsive_tablet'] === 'yes' ) {
			$classes[] = 'counter-centered-in-responsive-tablet';
		}
		if ( $settings['everything_centered_in_responsive_mobile'] === 'yes' ) {
			$classes[] = 'counter-centered-in-responsive-mobile';
		}
		$settings['classes'] = $classes;

		$settings['animation_duration'] = kodely_widgets_get_inline_attributes( $settings['counter_duration'], 'data-animation-duration' );

		//counter classes
		$counter_classes = array();
		$counter_classes[] = $settings['counter_custom_css_class'];
		$settings['counter_classes'] = $counter_classes;

		//title classes
		$title_classes = array();
		$title_classes[] = $settings['title_custom_css_class'];
		$settings['title_classes'] = $title_classes;

		wp_register_script( 'jquery-animatenumbers', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/jquery.animatenumbers.min.js', array( 'jquery' ), KODELY_WIDGETS_VERSION, true );
		wp_register_script( 'funfact-animate-number', KODELY_WIDGETS_ASSETS_URI . '/js/widgets/funfact-animate-number.js', array( 'jquery', 'jquery-animatenumbers' ), filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/js/widgets/funfact-animate-number.js' ), true );
		wp_enqueue_script( 'jquery-animatenumbers' );
		wp_enqueue_script( 'funfact-animate-number' );
		$settings['settings'] = $settings;

		//Produce HTML version by using the parameters (filename, variation, folder name, parameters, shortcode_ob_start)
		$html = kodely_widgets_get_shortcode_template_part( 'counter-skin-style2', null, 'counter-block/tpl', $settings, true );

		\kodely_widgets_print_html( $html );
	}
}