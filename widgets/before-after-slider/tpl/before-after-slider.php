<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}

	$kodely_widgets_image_src = static function ( $kodely_widgets_image ) {
		if ( ! is_array( $kodely_widgets_image ) ) {
			return '';
		}
		if ( ! empty( $kodely_widgets_image['id'] ) ) {
			$kodely_widgets_attachment = wp_get_attachment_image_src( $kodely_widgets_image['id'], 'full' );
			if ( is_array( $kodely_widgets_attachment ) ) {
				return $kodely_widgets_attachment[0];
			}
		}
		if ( ! empty( $kodely_widgets_image['url'] ) ) {
			return $kodely_widgets_image['url'];
		}
		return '';
	};

	$orientation        = isset( $orientation ) ? $orientation : 'horizontal';
	$default_offset_pct = isset( $default_offset_pct ) ? $default_offset_pct : '0.5';
	$no_overlay         = isset( $no_overlay ) ? $no_overlay : 'yes';
	$before_label       = isset( $before_label ) ? $before_label : '';
	$after_label        = isset( $after_label ) ? $after_label : '';
	$classes            = isset( $classes ) && is_array( $classes ) ? $classes : array();

	$kodely_widgets_before_src = isset( $slider_items['before_image'] ) ? $kodely_widgets_image_src( $slider_items['before_image'] ) : '';
	$kodely_widgets_after_src  = isset( $slider_items['after_image'] ) ? $kodely_widgets_image_src( $slider_items['after_image'] ) : '';
	if ( '' === $kodely_widgets_before_src || '' === $kodely_widgets_after_src ) {
		return;
	}
	?>
<div id="twentytwenty-slider-<?php echo esc_attr( wp_unique_id() ); ?>" class="twentytwenty-container tm-sc-before-after-slider <?php if ( ! empty( $classes ) ) { echo esc_attr( implode( ' ', $classes ) ); } ?>" data-orientation="<?php echo esc_attr( $orientation ); ?>" data-offset-percent="<?php echo esc_attr( $default_offset_pct ); ?>" data-no-overlay="<?php echo esc_attr( $no_overlay ); ?>" data-before-label="<?php echo esc_attr( $before_label ); ?>" data-after-label="<?php echo esc_attr( $after_label ); ?>">
	<img src="<?php echo esc_url( $kodely_widgets_before_src ); ?>" alt="<?php esc_attr_e( 'Before', 'kodely-widgets-for-elementor' ); ?>">
	<img src="<?php echo esc_url( $kodely_widgets_after_src ); ?>" alt="<?php esc_attr_e( 'After', 'kodely-widgets-for-elementor' ); ?>">
</div>
	<?php
};
