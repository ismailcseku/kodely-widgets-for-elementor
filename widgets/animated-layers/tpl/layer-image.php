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
	//classes_first
	$classes_first = array();
	if( !empty($display_type) ) {
		$classes_first[] = $display_type;
	}
	if( !empty($image_clip_path_animation) ) {
		$classes_first[] = $image_clip_path_animation;
	}
	if( !empty($image_animation_effect) ) {
		$classes_first[] = 'tm-animation '.$image_animation_effect;
	}
	$classes_first[] = $main_parent_wrapper_custom_css_class;
	if ( $make_item_fullwidth == 'yes' ) {
		$classes_first[] = 'layer-image-fullwidth';
	}
	$classes_first = $classes_first;


	$classes_layer_image_innner = array();
	if( !empty($image_hover_effect) ) {
		$classes_layer_image_innner[] = 'image-hover-'.$image_hover_effect;
	}
?>

<?php if( isset( $image ) && !empty( $image ) ) { ?>
<div class="layer-image-wrapper <?php echo esc_attr(implode(' ', $classes_first)); ?> elementor-repeater-item-<?php echo esc_attr( $item['_id'] ); ?>" style="<?php echo esc_attr($wrapper_inline_css); ?>">
	<div class="layer-inner layer-image <?php echo esc_attr($image_parent_custom_css_class); ?> <?php echo esc_attr($animation_type); ?>">
		<div class="layer-image-inner-wrapper <?php echo esc_attr(implode(' ', $classes_layer_image_innner)); ?>">
		<?php
			$kodely_widgets_image = ! empty( $image['id'] ) ? wp_get_attachment_image_src( $image['id'], $image_size ) : false;
			$image_alt = ! empty( $image['id'] ) ? get_post_meta( $image['id'], '_wp_attachment_image_alt', true ) : '';
			if ( ! empty( $kodely_widgets_image[0] ) ) :
		?>
			<img class="<?php echo esc_attr($image_custom_css_class); ?>" src="<?php echo esc_url( $kodely_widgets_image[0] ); ?>" width="<?php echo esc_attr( $kodely_widgets_image[1] ); ?>" height="<?php echo esc_attr( $kodely_widgets_image[2] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>">
		<?php endif; ?>
		</div>
	</div>
</div>
<?php } ?>
<?php
};
