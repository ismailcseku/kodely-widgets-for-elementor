<?php
/**
 * Registers a curated Lucide icon subset as "Kodely Icons" in Elementor.
 *
 * License: Lucide icons are ISC — GPL-compatible for wordpress.org.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Kodely_Widgets_Icons' ) ) {

	class Kodely_Widgets_Icons {

		const LIBRARY = 'kodely-icons';
		const VER     = '1.1.0';

		public static function init() {
			add_filter( 'elementor/icons_manager/additional_tabs', array( __CLASS__, 'register_tab' ) );
		}

		/**
		 * @param array $tabs Existing icon tabs.
		 * @return array
		 */
		public static function register_tab( $tabs ) {
			$tabs[ self::LIBRARY ] = array(
				'name'          => self::LIBRARY,
				'label'         => esc_html__( 'Kodely Icons', 'kodely-widgets-for-elementor' ),
				'url'           => KODELY_WIDGETS_ASSETS_URI . '/css/kodely-icons.css',
				'enqueue'       => array( KODELY_WIDGETS_ASSETS_URI . '/css/kodely-icons.css' ),
				'prefix'        => 'ei-',
				'displayPrefix' => 'ei',
				'labelIcon'     => 'ei ei-star',
				'ver'           => self::VER,
				'fetchJson'     => KODELY_WIDGETS_ASSETS_URI . '/icons/kodely-icons.js',
				'native'        => true,
			);

			return $tabs;
		}
	}
}
