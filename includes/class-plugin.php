<?php
/**
 * Registers Kodely Widgets widgets with Elementor.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Kodely_Widgets_Plugin' ) ) {

	class Kodely_Widgets_Plugin {

		/**
		 * @var self|null
		 */
		private static $instance = null;

		/**
		 * Widget folders and class names (respects Widgets Manager enable/disable).
		 *
		 * @return array
		 */
		private function widgets() {
			if ( function_exists( 'kodely_widgets_widgets_manager' ) ) {
				return kodely_widgets_widgets_manager()->get_enabled_widget_map();
			}

			// Fallback if manager is not loaded yet.
			$map = array();
			$registry = include KODELY_WIDGETS_ABS_PATH . 'includes/widgets-manager/widgets-registry.php';
			if ( ! is_array( $registry ) ) {
				return $map;
			}
			foreach ( $registry as $group ) {
				if ( empty( $group['widgets'] ) || ! is_array( $group['widgets'] ) ) {
					continue;
				}
				foreach ( $group['widgets'] as $widget ) {
					if ( empty( $widget['folder'] ) || empty( $widget['class'] ) ) {
						continue;
					}
					$map[ $widget['folder'] ] = $widget['class'];
				}
			}
			return $map;
		}

		/**
		 * @return self
		 */
		public static function instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}
			return self::$instance;
		}

		public function __construct() {
			add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
			add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 5 );
			add_action( 'elementor/editor/before_enqueue_scripts', array( $this, 'register_assets' ) );
			add_action( 'elementor/frontend/before_enqueue_scripts', array( $this, 'register_assets' ) );
			add_action( 'elementor/preview/enqueue_styles', array( $this, 'register_assets' ) );
			add_action( 'elementor/preview/enqueue_styles', array( $this, 'enqueue_preview_styles' ) );
			add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		}

		/**
		 * @param \Elementor\Elements_Manager $elements_manager Element manager.
		 */
		public function register_category( $elements_manager ) {
			$elements_manager->add_category(
				'kodely-widgets-for-elementor',
				array(
					'title' => esc_html__( 'Kodely Widgets', 'kodely-widgets-for-elementor' ),
					'icon'  => 'fa fa-plug',
				)
			);
		}

		/**
		 * Register shared styles and scripts. Do not enqueue them on every page.
		 */
		public function register_assets() {
			$ver = KODELY_WIDGETS_VERSION;

			wp_register_style(
				'kodely-widgets-for-elementor-base',
				KODELY_WIDGETS_ASSETS_URI . '/css/base.css',
				array(),
				$ver
			);
			wp_register_style(
				'kodely-widgets-for-elementor-isotope',
				KODELY_WIDGETS_ASSETS_URI . '/css/isotope-layout.css',
				array(),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/css/isotope-layout.css' )
			);
			wp_register_style(
				'kodely-widgets-for-elementor',
				KODELY_WIDGETS_ASSETS_URI . '/css/elementor-mascot.css',
				array( 'kodely-widgets-for-elementor-base', 'kodely-widgets-for-elementor-isotope' ),
				$ver
			);

			$direction_suffix = is_rtl() ? '.rtl' : '';
			wp_register_style(
				'kodely-widgets-for-elementor-widgets',
				KODELY_WIDGETS_ASSETS_URI . '/css/widgets-core/mascot-core-widgets-style' . $direction_suffix . '.css',
				array( 'kodely-widgets-for-elementor' ),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/css/widgets-core/mascot-core-widgets-style' . $direction_suffix . '.css' )
			);

			wp_register_style(
				'kodely-widgets-for-elementor-icons',
				KODELY_WIDGETS_ASSETS_URI . '/css/kodely-icons.css',
				array(),
				$ver
			);

			// Slim Bootstrap 5.3 grid (containers / row / col / gutters / flex align). No reboot.
			if ( function_exists( 'kodely_widgets_register_bootstrap_grid' ) ) {
				kodely_widgets_register_bootstrap_grid();
			} else {
				wp_register_style(
					'kodely-widgets-for-elementor-bootstrap-grid',
					KODELY_WIDGETS_ASSETS_URI . '/css/bootstrap-grid' . $direction_suffix . '.css',
					array(),
					$ver
				);
			}

			wp_register_script(
				'kodely-widgets-for-elementor-js',
				KODELY_WIDGETS_ASSETS_URI . '/js/elementor-mascot.js',
				array( 'jquery' ),
				$ver,
				true
			);
			kodely_widgets_set_admin_ajax_url();

			if ( ! wp_script_is( 'swiper', 'registered' ) && file_exists( KODELY_WIDGETS_ABS_PATH . 'assets/js/plugins/swiper/swiper.min.js' ) ) {
				wp_register_script( 'swiper', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/swiper/swiper.min.js', array( 'jquery' ), '14.5.0', true );
				wp_register_style( 'swiper', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/swiper/swiper.min.css', array(), '14.5.0' );
			}

			if ( ! wp_script_is( 'isotope', 'registered' ) ) {
				wp_register_script( 'isotope', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/isotope/isotope.pkgd.min.js', array( 'jquery' ), '3.0.6', true );
			}
			wp_register_script(
				'kodely-widgets-for-elementor-isotope',
				KODELY_WIDGETS_ASSETS_URI . '/js/isotope-init.js',
				array( 'jquery', 'imagesloaded', 'isotope' ),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/js/isotope-init.js' ),
				true
			);

			wp_register_script( 'lightgallery', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/lightgallery/js/lightgallery.min.js', array( 'jquery' ), '1.6.10', true );
			wp_register_style( 'lightgallery', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/lightgallery/css/lightgallery.min.css', array(), '1.6.10' );
			wp_register_script( 'mediko-custom-lightgallery', KODELY_WIDGETS_ASSETS_URI . '/js/custom-lightgallery.js', array( 'jquery', 'lightgallery' ), $ver, true );
			wp_register_script( 'jquery-appear', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/jquery.appear.js', array( 'jquery' ), '0.3.6', true );
			wp_register_script( 'jquery-parallax-scroll', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/jquery.parallax-scroll.js', array( 'jquery' ), '1.0.0', true );
			wp_register_script( 'jquery-animatenumbers', KODELY_WIDGETS_ASSETS_URI . '/js/plugins/jquery.animatenumbers.min.js', array( 'jquery' ), $ver, true );
			wp_register_script(
				'funfact-animate-number',
				KODELY_WIDGETS_ASSETS_URI . '/js/widgets/funfact-animate-number.js',
				array( 'jquery', 'jquery-animatenumbers' ),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/js/widgets/funfact-animate-number.js' ),
				true
			);
			wp_register_script(
				'tm-accordion',
				KODELY_WIDGETS_ASSETS_URI . '/js/widgets/accordion.js',
				array( 'jquery' ),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/js/widgets/accordion.js' ),
				true
			);

			wp_register_script(
				'kodely-widgets-for-elementor-swiper-init',
				KODELY_WIDGETS_ASSETS_URI . '/js/swiper-init.js',
				array( 'jquery', 'swiper' ),
				filemtime( KODELY_WIDGETS_ABS_PATH . 'assets/js/swiper-init.js' ),
				true
			);

			wp_enqueue_style( 'kodely-widgets-for-elementor-widgets' );
		}

		/**
		 * Styles that must be present in the Elementor preview iframe
		 * (enqueue-during-render is not always printed there).
		 */
		public function enqueue_preview_styles() {
			if ( function_exists( 'kodely_widgets_enqueue_bootstrap_grid' ) ) {
				kodely_widgets_enqueue_bootstrap_grid();
			}
		}

		/**
		 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
		 */
		public function register_widgets( $widgets_manager ) {
			if ( kodely_widgets_is_activation_request() ) {
				return;
			}

			foreach ( $this->widgets() as $folder => $class_name ) {
				$widget_file = KODELY_WIDGETS_ABS_PATH . $folder . '/widget.php';

				if ( ! file_exists( $widget_file ) ) {
					continue;
				}

				require_once $widget_file;

				if ( function_exists( 'kodely_widgets_skins_manager' ) ) {
					$skin_slug = kodely_widgets_skins_manager()->folder_to_slug( $folder );
					kodely_widgets_skins_manager()->require_enabled_skin_files( $folder, $skin_slug );
				} else {
					foreach ( glob( KODELY_WIDGETS_ABS_PATH . $folder . '/skins/*.php' ) as $skin_file ) {
						require_once $skin_file;
					}
				}

				if ( class_exists( $class_name ) ) {
					$widgets_manager->register( new $class_name() );
				}
			}
		}
	}
}
