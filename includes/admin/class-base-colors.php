<?php
/**
 * Admin: Base default theme colors (--theme-color1…4).
 * Each color can use a custom hex or an Elementor Global Color.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Kodely_Widgets_Base_Colors' ) ) {

	class Kodely_Widgets_Base_Colors {

		const SLUG         = 'kodely-widgets-for-elementor-base-colors';
		const OPTION_KEY   = 'kodely_widgets_base_colors';
		const NONCE_ACTION = 'kodely_widgets_save_base_colors';

		/**
		 * @return array<string,string>
		 */
		public static function defaults() {
			return array(
				'color1' => '#1b6bff',
				'color2' => '#111827',
				'color3' => '#0f766e',
				'color4' => '#f59e0b',
			);
		}

		/**
		 * Elementor Site Settings > Global Colors each slot follows until it is changed
		 * on the Base default colors page.
		 *
		 * @return array<string,string>
		 */
		public static function default_global_ids() {
			return array(
				'color1' => 'primary',
				'color2' => 'text',
				'color3' => 'secondary',
				'color4' => 'accent',
			);
		}

		/**
		 * Default per-slot settings. Each slot follows an Elementor Global Color, so
		 * a template kit import styles the widgets from its own Site Settings. The hex
		 * is the fallback when Elementor has no matching global color.
		 *
		 * @return array<string,array{source:string,global_id:string,hex:string}>
		 */
		public static function default_settings() {
			$global_ids = self::default_global_ids();
			$out        = array();
			foreach ( self::defaults() as $key => $hex ) {
				$out[ $key ] = array(
					'source'    => 'global',
					'global_id' => isset( $global_ids[ $key ] ) ? $global_ids[ $key ] : '',
					'hex'       => $hex,
				);
			}
			return $out;
		}

		/**
		 * @param mixed  $raw          Saved value (legacy string or array).
		 * @param string $fallback_hex Default hex.
		 * @return array{source:string,global_id:string,hex:string}
		 */
		public static function normalize_entry( $raw, $fallback_hex ) {
			$fallback_hex = self::sanitize_hex( $fallback_hex, '#000000' );

			if ( is_string( $raw ) ) {
				return array(
					'source'    => 'custom',
					'global_id' => '',
					'hex'       => self::sanitize_hex( $raw, $fallback_hex ),
				);
			}

			if ( ! is_array( $raw ) ) {
				return array(
					'source'    => 'custom',
					'global_id' => '',
					'hex'       => $fallback_hex,
				);
			}

			$source = isset( $raw['source'] ) ? sanitize_key( $raw['source'] ) : 'custom';
			if ( ! in_array( $source, array( 'custom', 'global' ), true ) ) {
				$source = 'custom';
			}

			$global_id = isset( $raw['global_id'] ) ? self::sanitize_global_id( $raw['global_id'] ) : '';
			$hex       = self::sanitize_hex( isset( $raw['hex'] ) ? $raw['hex'] : $fallback_hex, $fallback_hex );

			// Legacy keys: color1 stored as plain hex under same option shape.
			if ( empty( $raw['source'] ) && empty( $raw['hex'] ) && isset( $raw[0] ) ) {
				$hex = self::sanitize_hex( $raw[0], $fallback_hex );
			}

			return array(
				'source'    => $source,
				'global_id' => $global_id,
				'hex'       => $hex,
			);
		}

		/**
		 * @param string $id Global color _id.
		 * @return string
		 */
		public static function sanitize_global_id( $id ) {
			$id = is_string( $id ) ? trim( $id ) : '';
			if ( '' === $id ) {
				return '';
			}
			$id = preg_replace( '/[^A-Za-z0-9_-]/', '', $id );
			return is_string( $id ) ? $id : '';
		}

		/**
		 * Full settings for all four slots.
		 *
		 * @return array<string,array{source:string,global_id:string,hex:string}>
		 */
		public static function get_settings() {
			$saved    = get_option( self::OPTION_KEY, array() );
			$defaults = self::default_settings();
			$out      = array();

			if ( ! is_array( $saved ) ) {
				$saved = array();
			}

			foreach ( $defaults as $key => $default_entry ) {
				$raw = array_key_exists( $key, $saved ) ? $saved[ $key ] : $default_entry;
				$out[ $key ] = self::normalize_entry( $raw, $default_entry['hex'] );
			}

			return $out;
		}

		/**
		 * Resolved hex map (for code that only needs colors).
		 *
		 * @return array<string,string>
		 */
		public static function get_colors() {
			$settings = self::get_settings();
			$out      = array();
			foreach ( $settings as $key => $entry ) {
				$out[ $key ] = self::resolve_hex( $entry );
			}
			return $out;
		}

		/**
		 * @param array{source:string,global_id:string,hex:string} $entry Slot settings.
		 * @return string
		 */
		public static function resolve_hex( $entry ) {
			$entry = self::normalize_entry( $entry, '#000000' );
			if ( 'global' === $entry['source'] && $entry['global_id'] ) {
				$globals = self::get_elementor_global_colors();
				if ( isset( $globals[ $entry['global_id'] ]['color'] ) ) {
					return self::sanitize_hex( $globals[ $entry['global_id'] ]['color'], $entry['hex'] );
				}
			}
			return $entry['hex'];
		}

		/**
		 * Elementor kit system + custom colors, keyed by _id.
		 *
		 * @return array<string,array{id:string,title:string,color:string}>
		 */
		public static function get_elementor_global_colors() {
			static $cache = null;
			if ( null !== $cache ) {
				return $cache;
			}

			$cache = array();

			if ( ! did_action( 'elementor/loaded' ) && ! class_exists( '\Elementor\Plugin' ) ) {
				return $cache;
			}

			try {
				if ( ! isset( \Elementor\Plugin::$instance->kits_manager ) ) {
					return $cache;
				}
				$kits_manager = \Elementor\Plugin::$instance->kits_manager;
				$kit          = null;
				if ( method_exists( $kits_manager, 'get_active_kit' ) ) {
					$kit = $kits_manager->get_active_kit();
				}
				if ( ( ! $kit || ( method_exists( $kit, 'get_id' ) && ! $kit->get_id() ) ) && method_exists( $kits_manager, 'get_active_kit_for_frontend' ) ) {
					$kit = $kits_manager->get_active_kit_for_frontend();
				}
				if ( ! $kit ) {
					return $cache;
				}

				$system = method_exists( $kit, 'get_settings_for_display' )
					? $kit->get_settings_for_display( 'system_colors' )
					: $kit->get_settings( 'system_colors' );
				$custom = method_exists( $kit, 'get_settings_for_display' )
					? $kit->get_settings_for_display( 'custom_colors' )
					: $kit->get_settings( 'custom_colors' );

				foreach ( array( $system, $custom ) as $group ) {
					if ( ! is_array( $group ) ) {
						continue;
					}
					foreach ( $group as $item ) {
						if ( empty( $item['_id'] ) ) {
							continue;
						}
						$id = self::sanitize_global_id( $item['_id'] );
						if ( '' === $id ) {
							continue;
						}
						$cache[ $id ] = array(
							'id'    => $id,
							'title' => isset( $item['title'] ) ? (string) $item['title'] : $id,
							'color' => self::sanitize_hex( isset( $item['color'] ) ? $item['color'] : '#000000', '#000000' ),
						);
					}
				}
			} catch ( \Throwable $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement.DetectedCatch
				$cache = array();
			}

			return $cache;
		}

		/**
		 * @param string $hex     Color value.
		 * @param string $fallback Fallback hex.
		 * @return string
		 */
		public static function sanitize_hex( $hex, $fallback = '#000000' ) {
			$hex = is_string( $hex ) ? trim( $hex ) : '';
			if ( preg_match( '/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/', $hex ) ) {
				if ( 4 === strlen( $hex ) ) {
					$hex = '#' . $hex[1] . $hex[1] . $hex[2] . $hex[2] . $hex[3] . $hex[3];
				}
				return strtolower( $hex );
			}
			return strtolower( $fallback );
		}

		/**
		 * @param string $hex Hex color.
		 * @return string "r, g, b"
		 */
		public static function hex_to_rgb_channels( $hex ) {
			$hex = ltrim( self::sanitize_hex( $hex ), '#' );
			if ( 3 === strlen( $hex ) ) {
				$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
			}
			$r = hexdec( substr( $hex, 0, 2 ) );
			$g = hexdec( substr( $hex, 2, 2 ) );
			$b = hexdec( substr( $hex, 4, 2 ) );
			return $r . ', ' . $g . ', ' . $b;
		}

		/**
		 * @param string $hex Background hex.
		 * @return string
		 */
		public static function contrast_text( $hex ) {
			$hex = ltrim( self::sanitize_hex( $hex ), '#' );
			$r   = hexdec( substr( $hex, 0, 2 ) );
			$g   = hexdec( substr( $hex, 2, 2 ) );
			$b   = hexdec( substr( $hex, 4, 2 ) );
			$luma = ( 0.299 * $r + 0.587 * $g + 0.114 * $b );
			return ( $luma > 186 ) ? '#111827' : '#ffffff';
		}

		/**
		 * Lighten (toward white) or darken (toward black) a hex color.
		 *
		 * @param string $hex    Hex color.
		 * @param float  $amount 0..1 share moved toward the target.
		 * @param bool   $lighten True to lighten, false to darken.
		 * @return string
		 */
		public static function shade_hex( $hex, $amount, $lighten ) {
			$hex    = ltrim( self::sanitize_hex( $hex ), '#' );
			$target = $lighten ? 255 : 0;
			$out    = '#';
			foreach ( array( 0, 2, 4 ) as $offset ) {
				$channel = hexdec( substr( $hex, $offset, 2 ) );
				$channel = (int) round( $channel + ( $target - $channel ) * $amount );
				$out    .= str_pad( dechex( max( 0, min( 255, $channel ) ) ), 2, '0', STR_PAD_LEFT );
			}
			return $out;
		}

		/**
		 * CSS custom properties block.
		 *
		 * @return string
		 */
		public static function css_variables() {
			$settings = self::get_settings();
			// Elementor defines --e-global-color-* on .elementor-kit-N, which is the <body>
			// element. A :root-only declaration can never see them, so body gets the same
			// block and resolves the live Site Settings colors (:root keeps the hex fallback).
			$lines    = array( ':root,body{' );

			foreach ( $settings as $key => $entry ) {
				$n          = substr( $key, -1 ); // 1..4
				$resolved   = self::resolve_hex( $entry );
				$css_value  = $resolved;

				if ( 'global' === $entry['source'] && $entry['global_id'] ) {
					// Stay linked to Elementor globals when present.
					$css_value = 'var(--e-global-color-' . $entry['global_id'] . ', ' . $resolved . ')';
				}

				$lines[] = '--theme-color' . $n . ':' . $css_value . ';';
				$lines[] = '--theme-color' . $n . '-rgb:' . self::hex_to_rgb_channels( $resolved ) . ';';
				$lines[] = '--theme-color' . $n . '-text-color:' . self::contrast_text( $resolved ) . ';';
				$lines[] = '--text-color-bg-theme-color' . $n . ':' . self::contrast_text( $resolved ) . ';';
				$lines[] = '--theme-color' . $n . '-lighter:' . self::shade_hex( $resolved, 0.2, true ) . ';';
				$lines[] = '--theme-color' . $n . '-darker:' . self::shade_hex( $resolved, 0.2, false ) . ';';
			}

			$lines[] = '}';
			return implode( '', $lines );
		}

		public static function init() {
			add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 12 );
			add_action( 'admin_init', array( __CLASS__, 'handle_save' ) );
			add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin' ) );
			add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_front_vars' ), 20 );
			add_action( 'elementor/editor/after_enqueue_styles', array( __CLASS__, 'enqueue_front_vars' ) );
			add_action( 'elementor/frontend/after_enqueue_styles', array( __CLASS__, 'enqueue_front_vars' ) );
			add_action( 'elementor/preview/enqueue_styles', array( __CLASS__, 'enqueue_front_vars' ) );
		}

		public static function register_menu() {
			if ( ! class_exists( 'Kodely_Widgets_Admin' ) ) {
				return;
			}
			add_submenu_page(
				Kodely_Widgets_Admin::MENU_SLUG,
				esc_html__( 'Base default colors', 'kodely-widgets-for-elementor' ),
				esc_html__( 'Base default colors', 'kodely-widgets-for-elementor' ),
				'manage_options',
				self::SLUG,
				array( __CLASS__, 'render_page' )
			);
		}

		/**
		 * @param string $hook_suffix Admin hook.
		 */
		public static function enqueue_admin( $hook_suffix ) {
			if ( empty( $_GET['page'] ) || self::SLUG !== $_GET['page'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
				return;
			}
			wp_enqueue_style( 'wp-color-picker' );
			wp_enqueue_script( 'wp-color-picker' );
			wp_enqueue_style(
				'kodely-widgets-for-elementor-base-colors-admin',
				KODELY_WIDGETS_ASSETS_URI . '/css/admin-base-colors.css',
				array( 'wp-color-picker' ),
				KODELY_WIDGETS_VERSION
			);
			wp_enqueue_script(
				'kodely-widgets-for-elementor-base-colors-admin',
				KODELY_WIDGETS_ASSETS_URI . '/js/admin-base-colors.js',
				array( 'jquery', 'wp-color-picker' ),
				KODELY_WIDGETS_VERSION,
				true
			);
		}

		public static function enqueue_front_vars() {
			static $done = false;
			if ( $done ) {
				return;
			}
			$done = true;

			$handle = 'kodely-widgets-for-elementor-base-colors-vars';
			if ( ! wp_style_is( $handle, 'registered' ) ) {
				wp_register_style( $handle, false, array(), KODELY_WIDGETS_VERSION );
			}
			wp_enqueue_style( $handle );
			wp_add_inline_style( $handle, self::css_variables() );
		}

		public static function handle_save() {
			if ( empty( $_POST['kodely_widgets_base_colors_submit'] ) ) {
				return;
			}
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}
			check_admin_referer( self::NONCE_ACTION );

			$defaults = self::default_settings();
			$globals  = self::get_elementor_global_colors();
			$colors   = array();

			foreach ( $defaults as $key => $default_entry ) {
				$source    = isset( $_POST[ $key . '_source' ] ) ? sanitize_key( wp_unslash( $_POST[ $key . '_source' ] ) ) : 'custom'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$global_id = isset( $_POST[ $key . '_global_id' ] ) ? self::sanitize_global_id( wp_unslash( $_POST[ $key . '_global_id' ] ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
				$hex_raw   = isset( $_POST[ $key . '_hex' ] ) ? wp_unslash( $_POST[ $key . '_hex' ] ) : $default_entry['hex']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

				if ( ! in_array( $source, array( 'custom', 'global' ), true ) ) {
					$source = 'custom';
				}
				if ( 'global' === $source ) {
					if ( '' === $global_id || ! isset( $globals[ $global_id ] ) ) {
						// Fall back to custom if the chosen global is missing.
						$source    = 'custom';
						$global_id = '';
					}
				} else {
					$global_id = '';
				}

				$colors[ $key ] = array(
					'source'    => $source,
					'global_id' => $global_id,
					'hex'       => self::sanitize_hex( $hex_raw, $default_entry['hex'] ),
				);
			}

			update_option( self::OPTION_KEY, $colors, false );

			add_settings_error(
				'kodely_widgets_base_colors',
				'kodely_widgets_base_colors_saved',
				esc_html__( 'Base default colors saved.', 'kodely-widgets-for-elementor' ),
				'success'
			);
		}

		public static function render_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'You are not allowed to access this page.', 'kodely-widgets-for-elementor' ) );
			}

			$settings = self::get_settings();
			$globals  = self::get_elementor_global_colors();
			$labels   = array(
				'color1' => esc_html__( 'Theme Color 1', 'kodely-widgets-for-elementor' ),
				'color2' => esc_html__( 'Theme Color 2', 'kodely-widgets-for-elementor' ),
				'color3' => esc_html__( 'Theme Color 3', 'kodely-widgets-for-elementor' ),
				'color4' => esc_html__( 'Theme Color 4', 'kodely-widgets-for-elementor' ),
			);
			$hints    = array(
				'color1' => esc_html__( 'Primary accent (buttons, social backgrounds, highlights).', 'kodely-widgets-for-elementor' ),
				'color2' => esc_html__( 'Secondary / dark accent.', 'kodely-widgets-for-elementor' ),
				'color3' => esc_html__( 'Tertiary accent (icons, share, secondary highlights).', 'kodely-widgets-for-elementor' ),
				'color4' => esc_html__( 'Quaternary accent.', 'kodely-widgets-for-elementor' ),
			);
			?>
			<div class="wrap kodely-base-colors">
				<h1><?php esc_html_e( 'Base default colors', 'kodely-widgets-for-elementor' ); ?></h1>
				<p class="kodely-base-colors__intro">
					<?php esc_html_e( 'These colors set the CSS variables used across Kodely Widgets skins (--theme-color1 through --theme-color4). By default they follow Elementor Site Settings: Primary, Text, Secondary and Accent. Choose a different Elementor Global Color, or pick a custom hex.', 'kodely-widgets-for-elementor' ); ?>
				</p>

				<?php if ( empty( $globals ) ) : ?>
					<div class="notice notice-warning inline">
						<p><?php esc_html_e( 'Elementor Global Colors were not found. You can still use custom colors. Open Elementor → Site Settings → Global Colors after Elementor is active to link them here.', 'kodely-widgets-for-elementor' ); ?></p>
					</div>
				<?php endif; ?>

				<?php settings_errors( 'kodely_widgets_base_colors' ); ?>

				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_ACTION ); ?>
					<div class="kodely-base-colors__grid">
						<?php foreach ( $labels as $key => $label ) : ?>
							<?php
							$entry      = $settings[ $key ];
							$resolved   = self::resolve_hex( $entry );
							$is_global  = ( 'global' === $entry['source'] && $entry['global_id'] );
							$source_val = $is_global ? 'global' : 'custom';
							?>
							<div class="kodely-base-colors__card" data-color-key="<?php echo esc_attr( $key ); ?>">
								<label class="kodely-base-colors__label" for="<?php echo esc_attr( $key ); ?>_source">
									<span class="kodely-base-colors__swatch" style="background:<?php echo esc_attr( $resolved ); ?>" data-swatch></span>
									<span><?php echo esc_html( $label ); ?></span>
								</label>

								<p class="kodely-base-colors__field-label"><?php esc_html_e( 'Color source', 'kodely-widgets-for-elementor' ); ?></p>
								<select
									class="kodely-base-colors__source"
									id="<?php echo esc_attr( $key ); ?>_source"
									name="<?php echo esc_attr( $key ); ?>_source"
									data-source-select
								>
									<option value="custom" <?php selected( $source_val, 'custom' ); ?>><?php esc_html_e( 'Custom color', 'kodely-widgets-for-elementor' ); ?></option>
									<option value="global" <?php selected( $source_val, 'global' ); ?> <?php disabled( empty( $globals ) ); ?>>
										<?php esc_html_e( 'Elementor Global Color', 'kodely-widgets-for-elementor' ); ?>
									</option>
								</select>

								<div class="kodely-base-colors__global-wrap" data-global-wrap <?php echo $is_global ? '' : 'hidden'; ?>>
									<p class="kodely-base-colors__field-label"><?php esc_html_e( 'Global color', 'kodely-widgets-for-elementor' ); ?></p>
									<select
										class="kodely-base-colors__global"
										id="<?php echo esc_attr( $key ); ?>_global_id"
										name="<?php echo esc_attr( $key ); ?>_global_id"
										data-global-select
									>
										<option value=""><?php esc_html_e( '— Select —', 'kodely-widgets-for-elementor' ); ?></option>
										<?php foreach ( $globals as $g ) : ?>
											<option
												value="<?php echo esc_attr( $g['id'] ); ?>"
												data-color="<?php echo esc_attr( $g['color'] ); ?>"
												<?php selected( $entry['global_id'], $g['id'] ); ?>
											>
												<?php echo esc_html( $g['title'] . ' (' . $g['color'] . ')' ); ?>
											</option>
										<?php endforeach; ?>
									</select>
									<p class="description kodely-base-colors__global-hint">
										<code>--e-global-color-<?php echo $entry['global_id'] ? esc_html( $entry['global_id'] ) : '…'; ?></code>
									</p>
								</div>

								<div class="kodely-base-colors__custom-wrap" data-custom-wrap <?php echo $is_global ? 'hidden' : ''; ?>>
									<p class="kodely-base-colors__field-label"><?php esc_html_e( 'Custom hex', 'kodely-widgets-for-elementor' ); ?></p>
									<input
										type="text"
										class="kodely-base-color-field"
										id="<?php echo esc_attr( $key ); ?>_hex"
										name="<?php echo esc_attr( $key ); ?>_hex"
										value="<?php echo esc_attr( $entry['hex'] ); ?>"
										data-default-color="<?php echo esc_attr( self::defaults()[ $key ] ); ?>"
										data-hex-input
									/>
								</div>

								<p class="description"><?php echo esc_html( $hints[ $key ] ); ?></p>
								<p class="kodely-base-colors__var"><code>--theme-<?php echo esc_html( $key ); ?></code></p>
							</div>
						<?php endforeach; ?>
					</div>

					<p class="submit">
						<button type="submit" name="kodely_widgets_base_colors_submit" class="button button-primary" value="1">
							<?php esc_html_e( 'Save colors', 'kodely-widgets-for-elementor' ); ?>
						</button>
					</p>
				</form>
			</div>
			<?php
		}
	}
}
