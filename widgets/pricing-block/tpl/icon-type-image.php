<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

		<?php
			$image = ! empty( $pricing_icon_image['id'] ) ? wp_get_attachment_image_src( $pricing_icon_image['id'], $pricing_icon_image_size ) : false;
			if ( empty( $image[0] ) ) {
				return;
			}
			$image_alt = get_post_meta( $pricing_icon_image['id'], '_wp_attachment_image_alt', true );
		?>
<div class="pricing-icon icon-img">
	<img src="<?php echo esc_url( $image[0] ); ?>" width="<?php echo esc_attr( $image[1] ); ?>" height="<?php echo esc_attr( $image[2] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>">
</div><?php
};
