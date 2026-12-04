<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

			<?php if ( $sub_title ) { ?>
				<<?php echo esc_attr( $subtitle_tag );?> class="pricing-plan-subtitle <?php echo esc_attr(implode(' ', $sub_title_classes)); ?>"><?php echo wp_kses_post( $sub_title ); ?></<?php echo esc_attr( $subtitle_tag );?>>
			<?php } ?>
<?php
};
