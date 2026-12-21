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
	$featured_image = isset( $featured_image ) ? $featured_image : array();
	$featured_image_size = isset( $featured_image_size ) ? $featured_image_size : 'thumbnail';
	$image_url = '';
	$image_w = '';
	$image_h = '';
	$image_alt = '';
	if ( ! empty( $featured_image['id'] ) ) {
		$image = wp_get_attachment_image_src( $featured_image['id'], $featured_image_size );
		if ( $image ) {
			$image_url = $image[0];
			$image_w   = $image[1];
			$image_h   = $image[2];
		}
		$image_alt = get_post_meta( $featured_image['id'], '_wp_attachment_image_alt', true );
	} elseif ( ! empty( $featured_image['url'] ) ) {
		$image_url = $featured_image['url'];
	}
	if ( empty( $image_url ) ) {
		return;
	}
?>
<div class="award-featured-img">
	<img src="<?php echo esc_url( $image_url ); ?>"<?php if ( $image_w ) : ?> width="<?php echo esc_attr( $image_w ); ?>"<?php endif; ?><?php if ( $image_h ) : ?> height="<?php echo esc_attr( $image_h ); ?>"<?php endif; ?> alt="<?php echo esc_attr( $image_alt ); ?>">
</div>
<?php
};
