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
$icon_bg_url = '';
if ( ! empty( $icon_bg_img['id'] ) ) {
	$icon_bg = wp_get_attachment_image_src( $icon_bg_img['id'], 'full' );
	$icon_bg_url = ! empty( $icon_bg[0] ) ? $icon_bg[0] : '';
}
if ( $icon_bg_url ) { ?>
<div class="counter-icon counter-thumb" style="--counter-current-theme1-icon-bg-image: url('<?php echo esc_url( $icon_bg_url ); ?>');">
<?php } else {?>
<div class="counter-icon counter-thumb">
<?php }?>
<?php
	$image = ! empty( $image_icon['id'] ) ? wp_get_attachment_image_src( $image_icon['id'], 'large' ) : false;
	$image_alt = ! empty( $image_icon['id'] ) ? get_post_meta( $image_icon['id'], '_wp_attachment_image_alt', true ) : '';
	if( !empty($image[0]) ) {
?>
<img src="<?php echo esc_url( $image[0] ); ?>" alt="<?php echo esc_html( $image_alt ) ?>">
<?php } ?>
</div><?php
};
