<?php
/**
 * Converts imported Elementor JSON for Kodely Widgets.
 *
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Kodely_Widgets_Layout_Converter' ) ) {

	class Kodely_Widgets_Layout_Converter {

		/**
		 * Optional remaps when source used different widget type IDs.
		 *
		 * @return array<string,string>
		 */
		public static function type_map() {
			return array(
				// Widget type aliases. Add more only if a source file used a different id.
				'kodely-team-block'             => 'tm-ele-team-block',
				'kodely-testimonial-block'      => 'tm-ele-testimonial-block',
				'kodely-service-block'          => 'tm-ele-service-block',
				'kodely-image-gallery'          => 'tm-ele-image-gallery2',
				'kodely-image-gallery2'         => 'tm-ele-image-gallery2',
				'kodely-features-block'         => 'tm-ele-features-block',
				'kodely-accordion'              => 'tm-ele-accordion',
				'kodely-section-title'          => 'tm-ele-section-title',
				'kodely-text-editor'            => 'tm-ele-text-editor',
				'kodely-text-editor-advanced'   => 'tm-ele-text-editor-advanced',
				'kodely-counter-block'          => 'tm-ele-counter-block',
				'kodely-working-block'          => 'tm-ele-working-block',
				'kodely-award-block'            => 'tm-ele-award-block',
				'kodely-funfact-counter'        => 'tm-ele-funfact-counter',
				'kodely-pricing-block'          => 'tm-ele-pricing-block',
				'kodely-pricing-plan'           => 'tm-ele-pricing-plan',
				'kodely-theme-button'           => 'tm-ele-theme-button',
				'kodely-swiper-carousel-arrow'  => 'tm-ele-swiper-carousel-arrow',
				'kodely-animated-layers'        => 'tm-ele-animated-layers',
				'kodely-contact-form-7'         => 'tm-ele-contact-form-7',
				'kodely-list'                   => 'tm-ele-list',
				'kodely-clients-logo'           => 'tm-ele-clients-logo',
				'kodely-blog'                   => 'tm-ele-blog',
				'kodely-circle-text'            => 'tm-ele-circle-text',
				'kodely-before-after-slider'    => 'tm-ele-before-after-slider',
			);
		}

		/**
		 * Widget types currently registered in Elementor (destination site).
		 *
		 * @return string[]
		 */
		public static function supported_widget_types() {
			$types = array();

			if ( class_exists( '\Elementor\Plugin' ) ) {
				foreach ( \Elementor\Plugin::$instance->widgets_manager->get_widget_types() as $name => $widget ) {
					$types[] = $name;
				}
			}

			return array_values( array_unique( $types ) );
		}

		/**
		 * Decode pasted/uploaded content into an Elementor document array.
		 *
		 * @param string $raw Raw JSON string.
		 * @return array|\WP_Error
		 */
		public static function decode( $raw ) {
			$raw = trim( (string) $raw );
			if ( '' === $raw ) {
				return new \WP_Error( 'empty', __( 'No JSON provided.', 'kodely-widgets-for-elementor' ) );
			}

			$data = json_decode( $raw, true );
			if ( JSON_ERROR_NONE !== json_last_error() ) {
				return new \WP_Error( 'json', __( 'Invalid JSON.', 'kodely-widgets-for-elementor' ) . ' ' . json_last_error_msg() );
			}

			// Elementor export sometimes wraps content.
			if ( isset( $data['content'] ) && is_array( $data['content'] ) ) {
				return $data;
			}

			// Bare elements array.
			if ( isset( $data[0] ) && is_array( $data[0] ) && isset( $data[0]['elType'] ) ) {
				return array(
					'content'       => $data,
					'page_settings' => array(),
					'version'       => '0.4',
					'type'          => 'page',
					'title'         => 'Converted Layout',
				);
			}

			return new \WP_Error( 'format', __( 'Unrecognized Elementor JSON format. Export a template or paste the content array.', 'kodely-widgets-for-elementor' ) );
		}

		/**
		 * Convert a document. Unsupported widgets become HTML placeholders (or are removed).
		 *
		 * @param array  $document Decoded document.
		 * @param string $unsupported_mode keep|html|remove
		 * @return array{document:array,report:array}
		 */
		public static function convert( array $document, $unsupported_mode = 'html' ) {
			$supported = self::supported_widget_types();
			$map       = self::type_map();
			$report    = array(
				'kept'      => array(),
				'mapped'    => array(),
				'replaced'  => array(),
				'removed'   => array(),
				'containers'=> 0,
			);

			$document['content'] = self::convert_elements(
				isset( $document['content'] ) && is_array( $document['content'] ) ? $document['content'] : array(),
				$supported,
				$map,
				$unsupported_mode,
				$report
			);

			if ( empty( $document['title'] ) ) {
				$document['title'] = 'Converted Layout';
			}
			if ( empty( $document['type'] ) ) {
				$document['type'] = 'page';
			}
			if ( empty( $document['version'] ) ) {
				$document['version'] = '0.4';
			}

			return array(
				'document' => $document,
				'report'   => $report,
			);
		}

		/**
		 * @param array  $elements
		 * @param string[] $supported
		 * @param array  $map
		 * @param string $unsupported_mode
		 * @param array  $report
		 * @return array
		 */
		private static function convert_elements( array $elements, array $supported, array $map, $unsupported_mode, array &$report ) {
			$out = array();

			foreach ( $elements as $element ) {
				if ( ! is_array( $element ) ) {
					continue;
				}

				$el_type = isset( $element['elType'] ) ? $element['elType'] : '';

				if ( 'widget' === $el_type ) {
					$converted = self::convert_widget( $element, $supported, $map, $unsupported_mode, $report );
					if ( null !== $converted ) {
						$out[] = $converted;
					}
					continue;
				}

				// section / column / container / etc.
				$report['containers']++;
				if ( ! empty( $element['elements'] ) && is_array( $element['elements'] ) ) {
					$element['elements'] = self::convert_elements( $element['elements'], $supported, $map, $unsupported_mode, $report );
				}
				$out[] = self::repair_atomic_props( $element );
			}

			return $out;
		}

		/**
		 * @param array  $element
		 * @param string[] $supported
		 * @param array  $map
		 * @param string $unsupported_mode
		 * @param array  $report
		 * @return array|null
		 */
		private static function convert_widget( array $element, array $supported, array $map, $unsupported_mode, array &$report ) {
			$type = isset( $element['widgetType'] ) ? (string) $element['widgetType'] : '';

			if ( isset( $map[ $type ] ) && $map[ $type ] !== $type ) {
				$report['mapped'][] = $type . ' → ' . $map[ $type ];
				$type               = $map[ $type ];
				$element['widgetType'] = $type;
			}

			if ( in_array( $type, $supported, true ) ) {
				$report['kept'][ $type ] = isset( $report['kept'][ $type ] ) ? $report['kept'][ $type ] + 1 : 1;
				return self::repair_atomic_props( $element );
			}

			if ( 'remove' === $unsupported_mode ) {
				$report['removed'][] = $type;
				return null;
			}

			if ( 'keep' === $unsupported_mode ) {
				$report['kept'][ $type ] = isset( $report['kept'][ $type ] ) ? $report['kept'][ $type ] + 1 : 1;
				return self::repair_atomic_props( $element );
			}

			// Default: replace with HTML placeholder so paste/import does not fail.
			$report['replaced'][] = $type;
			return self::to_html_placeholder( $element, $type );
		}

		/**
		 * Build an Elementor HTML widget from an unsupported widget.
		 *
		 * @param array  $element
		 * @param string $type
		 * @return array
		 */
		private static function to_html_placeholder( array $element, $type ) {
			$settings = isset( $element['settings'] ) && is_array( $element['settings'] ) ? $element['settings'] : array();
			$bits     = self::extract_text_bits( $settings );
			$title    = ! empty( $bits['title'] ) ? $bits['title'] : $type;
			$body     = ! empty( $bits['body'] ) ? $bits['body'] : '';

			$html  = '<!-- Converted from ' . esc_html( $type ) . ' by Kodely Widgets -->';
			$html .= '<div class="kodely-converted-widget" data-source-widget="' . esc_attr( $type ) . '">';
			$html .= '<p><strong>' . esc_html( $title ) . '</strong></p>';
			if ( $body ) {
				$html .= wp_kses_post( $body );
			} else {
				$html .= '<p><em>' . esc_html__( 'Unsupported widget — replace with a Kodely Widgets widget.', 'kodely-widgets-for-elementor' ) . '</em></p>';
			}
			$html .= '</div>';

			return array(
				'id'         => isset( $element['id'] ) ? $element['id'] : self::generate_id(),
				'elType'     => 'widget',
				'widgetType' => 'html',
				'settings'   => array(
					'html' => $html,
				),
				'elements'   => array(),
			);
		}

		/**
		 * Pull common text fields out of widget settings.
		 *
		 * @param array $settings
		 * @return array{title:string,body:string}
		 */
		private static function extract_text_bits( array $settings ) {
			$title_keys = array( 'title', 'heading', 'name', 'section_title', 'widget_title' );
			$body_keys  = array( 'content', 'description', 'editor', 'text', 'subtitle', 'desc' );

			$title = '';
			$body  = '';

			foreach ( $title_keys as $key ) {
				if ( ! empty( $settings[ $key ] ) && is_string( $settings[ $key ] ) ) {
					$title = wp_strip_all_tags( $settings[ $key ] );
					break;
				}
			}

			foreach ( $body_keys as $key ) {
				if ( ! empty( $settings[ $key ] ) && is_string( $settings[ $key ] ) ) {
					$body = $settings[ $key ];
					break;
				}
			}

			// Repeater-ish: first item text.
			if ( '' === $body ) {
				foreach ( $settings as $value ) {
					if ( ! is_array( $value ) || empty( $value[0] ) || ! is_array( $value[0] ) ) {
						continue;
					}
					$first = $value[0];
					foreach ( $body_keys as $key ) {
						if ( ! empty( $first[ $key ] ) && is_string( $first[ $key ] ) ) {
							$body = $first[ $key ];
							break 2;
						}
					}
				}
			}

			return array(
				'title' => $title,
				'body'  => $body,
			);
		}

		/**
		 * Put back Elementor atomic prop markers and class lists the editor will accept.
		 *
		 * @param array $element Elementor element.
		 * @return array
		 */
		private static function repair_atomic_props( array $element ) {
			return self::restore_prop_types( $element );
		}

		/**
		 * @param mixed $node Decoded JSON node.
		 * @return mixed
		 */
		private static function restore_prop_types( $node ) {
			if ( ! is_array( $node ) ) {
				return $node;
			}

			$clean = array();
			foreach ( $node as $key => $value ) {
				$value = self::restore_prop_types( $value );
				if ( is_string( $key ) && is_array( $value ) && array_key_exists( 'value', $value ) ) {
					$extra = array_diff( array_keys( $value ), array( '$$type', 'value', 'disabled' ) );
					if ( empty( $extra ) ) {
						if ( empty( $value['$$type'] ) && preg_match( '/^[a-z][a-z0-9_-]*$/i', $key ) ) {
							$value['$$type'] = $key;
						}
						if ( isset( $value['$$type'] ) && 'classes' === $value['$$type'] ) {
							$value['value'] = self::sanitize_class_list( $value['value'] );
						}
					}
				}
				$clean[ $key ] = $value;
			}

			return $clean;
		}

		/**
		 * Keep only class names Elementor's classes prop accepts.
		 *
		 * @param mixed $value Class list or a space-separated string.
		 * @return string[]
		 */
		private static function sanitize_class_list( $value ) {
			if ( is_string( $value ) ) {
				$value = preg_split( '/\s+/', trim( $value ) );
			}
			if ( ! is_array( $value ) ) {
				return array();
			}

			$classes = array();
			foreach ( $value as $class_name ) {
				if ( ! is_string( $class_name ) ) {
					continue;
				}
				foreach ( preg_split( '/\s+/', trim( $class_name ) ) as $part ) {
					if ( preg_match( '/^[a-z][a-z-_0-9]*$/i', $part ) ) {
						$classes[] = $part;
					}
				}
			}

			return array_values( $classes );
		}

		/**
		 * @return string
		 */
		private static function generate_id() {
			return substr( md5( uniqid( (string) wp_rand(), true ) ), 0, 7 );
		}

		/**
		 * Save converted document as an Elementor library template.
		 *
		 * @param array  $document
		 * @param string $title
		 * @return int|\WP_Error Template post ID.
		 */
		public static function save_as_template( array $document, $title = '' ) {
			if ( ! class_exists( '\Elementor\Plugin' ) ) {
				return new \WP_Error( 'elementor', __( 'Elementor is not active.', 'kodely-widgets-for-elementor' ) );
			}

			$title = $title ? $title : ( ! empty( $document['title'] ) ? $document['title'] : 'Converted Layout' );

			$post_id = wp_insert_post(
				array(
					'post_title'  => sanitize_text_field( $title ),
					'post_status' => 'publish',
					'post_type'   => 'elementor_library',
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				return $post_id;
			}

			$content = isset( $document['content'] ) ? $document['content'] : array();
			update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $content ) ) );
			update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
			update_post_meta( $post_id, '_elementor_template_type', ! empty( $document['type'] ) ? $document['type'] : 'page' );
			update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );

			if ( ! empty( $document['page_settings'] ) && is_array( $document['page_settings'] ) ) {
				update_post_meta( $post_id, '_elementor_page_settings', $document['page_settings'] );
			}

			return (int) $post_id;
		}
	}
}
