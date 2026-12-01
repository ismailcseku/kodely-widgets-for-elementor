<?php
/**
 * Standalone shims. This plugin does not read theme options.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'kodely_widgets_theme_installed' ) ) {
	/**
	 * Theme companion checks stay off. Widgets use their own controls.
	 *
	 * @return bool
	 */
	function kodely_widgets_theme_installed() {
		return false;
	}
}

if ( ! function_exists( 'kodely_widgets_theme_active' ) ) {
	/**
	 * @return bool
	 */
	function kodely_widgets_theme_active() {
		return false;
	}
}
