<?php
namespace KodelyAddons\Widgets\TeamBlock\Skins;
use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Image_Size;
use Elementor\Skin_Base as Elementor_Skin_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Skin_Style32 extends Elementor_Skin_Base {

	protected function _register_controls_actions() {
		add_action( 'elementor/element/tm-ele-team-block/tm_general/after_section_end', [ $this, 'register_layout_controls' ] );
	}

	public function get_id() {
		return 'skin-style32';
	}

	public function get_title() {
		return __( 'Skin Style32', 'kodely-widgets-for-elementor' );
	}

	public function register_layout_controls( Widget_Base $widget ) {
		$this->parent = $widget;
	}

	public function render() {
		kodely_widgets_enqueue_font_awesome();
		$settings = $this->parent->get_settings_for_display();

		$direction_suffix = is_rtl() ? '.rtl' : '';
		wp_enqueue_style(
			'team-block-style32',
			KODELY_WIDGETS_ASSETS_URI . '/css/shortcodes/team-block/team-block-style32' . $direction_suffix . '.css',
			array(),
			KODELY_WIDGETS_VERSION
		);
		wp_register_script(
			'team-block-style32',
			KODELY_WIDGETS_ASSETS_URI . '/js/widgets/team-block-style32.js',
			array( 'jquery' ),
			KODELY_WIDGETS_VERSION,
			true
		);
		wp_enqueue_script( 'team-block-style32' );

		$settings['icon_classes'] = array();
		$settings['holder_id']    = \kodely_widgets_get_isotope_holder_ID( 'team-block' );
		$settings['settings']     = $settings;

		$html = kodely_widgets_get_shortcode_template_part( 'team', $settings['display_type'], 'team-block/tpl', $settings, true );
		\kodely_widgets_print_html( $html );
	}
}
