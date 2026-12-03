<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<div class="funfact-icon funfact-thumb">
<?php
	$image = ! empty( $image_icon['id'] ) ? wp_get_attachment_image_src( $image_icon['id'], $image_icon_predefined_image_size ) : false;
	$image_alt = ! empty( $image_icon['id'] ) ? get_post_meta( $image_icon['id'], '_wp_attachment_image_alt', true ) : '';
	if ( ! empty( $image[0] ) ) {
?>
<img src="<?php echo esc_url( $image[0] ); ?>" alt="<?php echo esc_html( $image_alt ) ?>">
<?php } ?>
</div><?php
};
