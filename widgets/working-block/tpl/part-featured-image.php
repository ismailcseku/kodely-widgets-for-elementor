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
	$image = ! empty( $featured_image['id'] ) ? wp_get_attachment_image_src( $featured_image['id'], $featured_image_size ) : false;
	if ( empty( $image[0] ) ) {
		return;
	}
	?>
	<img src="<?php echo esc_url( $image[0] ); ?>" width="<?php echo esc_attr( $image[1] ); ?>" height="<?php echo esc_attr( $image[2] ); ?>" alt="<?php esc_attr_e( 'Image', 'kodely-widgets-for-elementor' ); ?>"><?php
};
