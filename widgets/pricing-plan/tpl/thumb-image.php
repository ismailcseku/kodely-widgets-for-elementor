<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

	<?php if( isset( $pricing_image['id'] ) && !empty( $pricing_image['id'] ) ): ?>
	<div class="pricing-plan-thumb <?php if( isset( $pricing_image_hover['id'] ) && !empty( $pricing_image_hover['id'] ) ) echo "has-thumb-hover" ?>">
		<?php $image = wp_get_attachment_image_src( $pricing_image['id'], $pricing_predefined_image_size ); ?>
		<?php if ( ! empty( $image[0] ) ) : ?>
		<img class="thumb" src="<?php echo esc_url( $image[0] ); ?>" alt="<?php esc_attr_e( 'Image', 'kodely-widgets-for-elementor'); ?>">
		<?php endif; ?>
		<?php if( isset( $pricing_image_hover['id'] ) && !empty( $pricing_image_hover['id'] ) ) { ?>
		<?php $image = wp_get_attachment_image_src( $pricing_image_hover['id'], $pricing_predefined_image_size ); ?>
		<?php if ( ! empty( $image[0] ) ) : ?>
		<img class="thumb-hover" src="<?php echo esc_url( $image[0] ); ?>" alt="<?php esc_attr_e( 'Image', 'kodely-widgets-for-elementor'); ?>">
		<?php endif; ?>
		<?php } ?>
	</div>
	<?php endif; ?><?php
};
