<?php
/**
 * Admin UI: Elementor JSON layout converter.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Kodely_Widgets_Converter_Page' ) ) {

	class Kodely_Widgets_Converter_Page {

		const SLUG = 'kodely-widgets-for-elementor-converter';

		public static function init() {
			add_action( 'admin_menu', array( __CLASS__, 'register_menu' ), 13 );
			add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
			add_action( 'admin_post_kodely_widgets_convert_layout', array( __CLASS__, 'handle_convert' ) );
		}

		/**
		 * @param string $hook_suffix Current admin screen.
		 */
		public static function enqueue_assets( $hook_suffix ) {
			if ( false === strpos( (string) $hook_suffix, self::SLUG ) ) {
				return;
			}

			wp_enqueue_script(
				'kodely-widgets-converter',
				KODELY_WIDGETS_ASSETS_URI . '/js/admin-converter.js',
				array(),
				KODELY_WIDGETS_VERSION,
				true
			);
		}

		public static function register_menu() {
			add_submenu_page(
				Kodely_Widgets_Admin::MENU_SLUG,
				__( 'Layout Converter', 'kodely-widgets-for-elementor' ),
				__( 'Layout Converter', 'kodely-widgets-for-elementor' ),
				'manage_options',
				self::SLUG,
				array( __CLASS__, 'render_page' )
			);
		}

		public static function render_page() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			$result   = get_transient( 'kodely_widgets_convert_result_' . get_current_user_id() );
			$download = '';
			$report   = null;
			$template = 0;

			if ( is_array( $result ) ) {
				delete_transient( 'kodely_widgets_convert_result_' . get_current_user_id() );
				$download = isset( $result['json'] ) ? $result['json'] : '';
				$report   = isset( $result['report'] ) ? $result['report'] : null;
				$template = isset( $result['template_id'] ) ? (int) $result['template_id'] : 0;
			}

			$convert_error = get_transient( 'kodely_widgets_convert_error_' . get_current_user_id() );
			if ( is_string( $convert_error ) && '' !== $convert_error ) {
				delete_transient( 'kodely_widgets_convert_error_' . get_current_user_id() );
			} else {
				$convert_error = '';
			}

			$supported = Kodely_Widgets_Layout_Converter::supported_widget_types();
			$tm_types  = array_values( array_filter( $supported, function ( $t ) {
				return 0 === strpos( $t, 'tm-ele-' );
			} ) );
			sort( $tm_types );
			?>
			<div class="wrap">
				<h1><?php echo esc_html__( 'Kodely Layout Converter', 'kodely-widgets-for-elementor' ); ?></h1>
				<p><?php echo esc_html__( 'Paste or upload exported Elementor JSON. Widgets this plugin does not include are converted so the layout can be imported with Hello Elementor and Kodely Widgets.', 'kodely-widgets-for-elementor' ); ?></p>

				<div class="card" style="max-width:960px;padding:16px 20px;margin-top:16px;">
					<h2 style="margin-top:0;"><?php echo esc_html__( 'How to use', 'kodely-widgets-for-elementor' ); ?></h2>
					<ol>
						<li><?php echo esc_html__( 'In Elementor, save the section or page as a template, then Templates → Saved Templates → Export (JSON).', 'kodely-widgets-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Upload that JSON here (or paste it). Choose what to do with widgets not included in Kodely Widgets.', 'kodely-widgets-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Download the converted JSON and import it via Elementor → Templates → Import, or save it directly as a library template.', 'kodely-widgets-for-elementor' ); ?></li>
						<li><?php echo esc_html__( 'Shortcut: for a single widget/section that only uses supported widgets (same tm-ele-* IDs), Elementor Ctrl+C / Ctrl+V between sites should work after a hard refresh.', 'kodely-widgets-for-elementor' ); ?></li>
					</ol>
					<p><strong><?php echo esc_html__( 'Supported Kodely widgets right now:', 'kodely-widgets-for-elementor' ); ?></strong> <?php echo esc_html( implode( ', ', $tm_types ) ); ?></p>
				</div>

				<?php if ( '' !== $convert_error ) : ?>
					<div class="notice notice-error" style="max-width:960px;">
						<p><?php echo esc_html( $convert_error ); ?></p>
					</div>
				<?php endif; ?>

				<?php if ( is_array( $report ) ) : ?>
					<div class="notice notice-success" style="max-width:960px;">
						<p><strong><?php echo esc_html__( 'Conversion complete.', 'kodely-widgets-for-elementor' ); ?></strong></p>
						<ul>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of containers kept. */
									__( 'Containers/sections kept: %d', 'kodely-widgets-for-elementor' ),
									(int) $report['containers']
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of widget types kept. */
									__( 'Widgets kept: %d types', 'kodely-widgets-for-elementor' ),
									count( $report['kept'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of mapped IDs. */
									__( 'Mapped IDs: %d', 'kodely-widgets-for-elementor' ),
									count( $report['mapped'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of items replaced with HTML. */
									__( 'Replaced with HTML: %d', 'kodely-widgets-for-elementor' ),
									count( $report['replaced'] )
								)
							);
							?></li>
							<li><?php
							echo esc_html(
								sprintf(
									/* translators: %d: number of items removed. */
									__( 'Removed: %d', 'kodely-widgets-for-elementor' ),
									count( $report['removed'] )
								)
							);
							?></li>
						</ul>
						<?php if ( ! empty( $report['replaced'] ) ) : ?>
							<p><code><?php echo esc_html( implode( ', ', array_unique( $report['replaced'] ) ) ); ?></code></p>
						<?php endif; ?>
						<?php if ( $template ) : ?>
							<p>
								<a class="button button-primary" href="<?php echo esc_url( admin_url( 'post.php?post=' . $template . '&action=elementor' ) ); ?>">
									<?php echo esc_html__( 'Open converted template in Elementor', 'kodely-widgets-for-elementor' ); ?>
								</a>
							</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" style="max-width:960px;margin-top:20px;">
					<input type="hidden" name="action" value="kodely_widgets_convert_layout" />
					<?php wp_nonce_field( 'kodely_widgets_convert_layout' ); ?>

					<table class="form-table" role="presentation">
						<tr>
							<th scope="row"><label for="kodely_json_file"><?php echo esc_html__( 'Upload JSON', 'kodely-widgets-for-elementor' ); ?></label></th>
							<td><input type="file" name="kodely_json_file" id="kodely_json_file" accept=".json,application/json" /></td>
						</tr>
						<tr>
							<th scope="row"><label for="kodely_json"><?php echo esc_html__( 'Or paste JSON', 'kodely-widgets-for-elementor' ); ?></label></th>
							<td><textarea name="kodely_json" id="kodely_json" rows="14" class="large-text code" placeholder="{ &quot;content&quot;: [ ... ] }"></textarea></td>
						</tr>
						<tr>
							<th scope="row"><?php echo esc_html__( 'Unsupported widgets', 'kodely-widgets-for-elementor' ); ?></th>
							<td>
								<label><input type="radio" name="unsupported_mode" value="html" checked /> <?php echo esc_html__( 'Replace with HTML placeholder (recommended)', 'kodely-widgets-for-elementor' ); ?></label><br />
								<label><input type="radio" name="unsupported_mode" value="remove" /> <?php echo esc_html__( 'Remove them', 'kodely-widgets-for-elementor' ); ?></label><br />
								<label><input type="radio" name="unsupported_mode" value="keep" /> <?php echo esc_html__( 'Keep as-is (import may show missing widgets)', 'kodely-widgets-for-elementor' ); ?></label>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="template_title"><?php echo esc_html__( 'Template title', 'kodely-widgets-for-elementor' ); ?></label></th>
							<td><input type="text" class="regular-text" name="template_title" id="template_title" value="Converted Layout" /></td>
						</tr>
						<tr>
							<th scope="row"><?php echo esc_html__( 'After convert', 'kodely-widgets-for-elementor' ); ?></th>
							<td>
								<label><input type="checkbox" name="save_template" value="1" checked /> <?php echo esc_html__( 'Save as Elementor library template', 'kodely-widgets-for-elementor' ); ?></label>
							</td>
						</tr>
					</table>

					<?php submit_button( __( 'Convert layout', 'kodely-widgets-for-elementor' ) ); ?>
				</form>

				<?php if ( $download ) : ?>
					<h2><?php echo esc_html__( 'Converted JSON', 'kodely-widgets-for-elementor' ); ?></h2>
					<p>
						<button type="button" class="button" id="kodely-download-json"><?php echo esc_html__( 'Download JSON', 'kodely-widgets-for-elementor' ); ?></button>
					</p>
					<textarea id="kodely-converted-json" rows="16" class="large-text code" readonly><?php echo esc_textarea( $download ); ?></textarea>
				<?php endif; ?>
			</div>
			<?php
		}

		/**
		 * Sanitize layout JSON before it is decoded or stored.
		 *
		 * @param mixed $raw Raw JSON.
		 * @return string
		 */
		public static function sanitize_layout_json( $raw ) {
			$raw = is_string( $raw ) ? wp_check_invalid_utf8( $raw, true ) : '';
			$decoded = json_decode( $raw, true );
			if ( ! is_array( $decoded ) ) {
				return wp_kses_post( $raw );
			}

			$encoded = wp_json_encode( self::sanitize_layout_node( $decoded ) );
			return is_string( $encoded ) ? $encoded : '';
		}

		/**
		 * Sanitize decoded layout values and their array keys.
		 *
		 * @param mixed $node Decoded JSON node.
		 * @return mixed
		 */
		private static function sanitize_layout_node( $node ) {
			if ( is_array( $node ) ) {
				$clean = array();
				foreach ( $node as $key => $value ) {
					if ( is_string( $key ) ) {
						$key = sanitize_text_field( $key );
						// Elementor atomic props use "$$type". A key without "$" drops that marker and save fails with "classes: invalid_value".
						if ( ! preg_match( '/^\$*[A-Za-z0-9_-]+$/', $key ) ) {
							continue;
						}
					}
					$clean[ $key ] = self::sanitize_layout_node( $value );
				}
				return $clean;
			}

			if ( is_string( $node ) ) {
				return wp_kses_post( $node );
			}

			if ( is_int( $node ) || is_float( $node ) || is_bool( $node ) || null === $node ) {
				return $node;
			}

			return '';
		}

		/**
		 * Send the user back to the converter with an error notice.
		 *
		 * @param string $message Error text.
		 */
		private static function redirect_with_error( $message ) {
			set_transient(
				'kodely_widgets_convert_error_' . get_current_user_id(),
				sanitize_text_field( $message ),
				MINUTE_IN_SECONDS
			);
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG ) );
			exit;
		}

		public static function handle_convert() {
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_die( esc_html__( 'Forbidden', 'kodely-widgets-for-elementor' ) );
			}
			check_admin_referer( 'kodely_widgets_convert_layout' );

			$raw = '';
			$upload_error = '';
			if ( isset( $_FILES['kodely_json_file'] ) && is_array( $_FILES['kodely_json_file'] ) ) {
				$file_error = isset( $_FILES['kodely_json_file']['error'] ) ? absint( $_FILES['kodely_json_file']['error'] ) : UPLOAD_ERR_NO_FILE;
				if ( UPLOAD_ERR_NO_FILE !== $file_error ) {
					$max = (int) wp_max_upload_size();
					// Do not unslash the temp path. On Windows that removes the backslashes and the upload is rejected.
					$tmp = isset( $_FILES['kodely_json_file']['tmp_name'] ) ? sanitize_text_field( $_FILES['kodely_json_file']['tmp_name'] ) : '';
					$size = isset( $_FILES['kodely_json_file']['size'] ) ? absint( $_FILES['kodely_json_file']['size'] ) : 0;
					if ( UPLOAD_ERR_OK !== $file_error || ! is_uploaded_file( $tmp ) ) {
						$upload_error = __( 'The JSON file could not be uploaded. Choose the file again.', 'kodely-widgets-for-elementor' );
					} elseif ( $size <= 0 || $size > $max ) {
						$upload_error = __( 'The JSON file is larger than the upload limit.', 'kodely-widgets-for-elementor' );
					} else {
						// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
						$raw = self::sanitize_layout_json( (string) file_get_contents( $tmp ) );
						if ( '' === trim( $raw ) ) {
							$upload_error = __( 'The uploaded file did not contain JSON.', 'kodely-widgets-for-elementor' );
						}
					}
				}
			}
			if ( '' === $raw && '' === $upload_error && isset( $_POST['kodely_json'] ) && is_string( $_POST['kodely_json'] ) ) {
				$raw = filter_var(
					wp_unslash( $_POST['kodely_json'] ),
					FILTER_CALLBACK,
					array(
						'options' => array( __CLASS__, 'sanitize_layout_json' ),
					)
				);
				if ( ! is_string( $raw ) ) {
					$raw = '';
				}
			}
			$raw = trim( $raw );
			if ( '' !== $upload_error ) {
				self::redirect_with_error( $upload_error );
			}

			$document = Kodely_Widgets_Layout_Converter::decode( $raw );
			if ( is_wp_error( $document ) ) {
				self::redirect_with_error( $document->get_error_message() );
			}

			$mode = isset( $_POST['unsupported_mode'] ) ? sanitize_key( wp_unslash( $_POST['unsupported_mode'] ) ) : 'html';
			if ( ! in_array( $mode, array( 'html', 'remove', 'keep' ), true ) ) {
				$mode = 'html';
			}

			$title = isset( $_POST['template_title'] ) ? sanitize_text_field( wp_unslash( $_POST['template_title'] ) ) : 'Converted Layout';
			$document['title'] = $title;

			$result   = Kodely_Widgets_Layout_Converter::convert( $document, $mode );
			$json     = wp_json_encode( $result['document'] );
			$template = 0;

			if ( ! empty( $_POST['save_template'] ) ) {
				$saved = Kodely_Widgets_Layout_Converter::save_as_template( $result['document'], $title );
				if ( ! is_wp_error( $saved ) ) {
					$template = $saved;
				}
			}

			set_transient(
				'kodely_widgets_convert_result_' . get_current_user_id(),
				array(
					'json'        => $json,
					'report'      => $result['report'],
					'template_id' => $template,
				),
				10 * MINUTE_IN_SECONDS
			);

			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG ) );
			exit;
		}
	}
}
