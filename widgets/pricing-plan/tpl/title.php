<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

			<?php if ( $title ) { ?>
				<<?php echo esc_attr( $title_tag );?> class="pricing-plan-title <?php echo esc_attr(implode(' ', $title_classes)); ?>">
					<?php echo wp_kses_post( $title ); ?>
				</<?php echo esc_attr( $title_tag );?>>
			<?php } ?>
<?php
};
