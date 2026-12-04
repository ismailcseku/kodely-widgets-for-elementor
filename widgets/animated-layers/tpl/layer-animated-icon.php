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
	$classes_first[] = $image_wrapper_custom_css_class;
	$classes_first = $classes_first;
?>
<div class="layer-image-wrapper <?php echo esc_attr(implode(' ', $classes_first)); ?> elementor-repeater-item-<?php echo esc_attr( $item['_id'] ); ?>" style="<?php echo esc_attr($wrapper_inline_css); ?>">
	
	<div class="layer-inner layer-animated-icon <?php echo esc_attr($animation_type); ?>">

		<?php
		$image = ! empty( $animated_icon['id'] ) ? wp_get_attachment_image_src( $animated_icon['id'], 'full' ) : false;
		if ( ! empty( $image[0] ) ) :
			$image_alt = get_post_meta( $animated_icon['id'], '_wp_attachment_image_alt', true );
		?>
		<img class="icon" src="<?php echo esc_url( $image[0] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>">
		<?php endif; ?>


		<?php
		$image = ! empty( $animated_icon_hover['id'] ) ? wp_get_attachment_image_src( $animated_icon_hover['id'], 'full' ) : false;
		if ( ! empty( $image[0] ) ) :
			$image_alt = get_post_meta( $animated_icon_hover['id'], '_wp_attachment_image_alt', true );
		?>
		<img class="icon-hover" src="<?php echo esc_url( $image[0] ); ?>" alt="<?php echo esc_html( $image_alt ); ?>">
		<?php endif; ?>
		
	</div>
</div><?php
};
