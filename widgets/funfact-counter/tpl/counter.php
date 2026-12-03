<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<<?php echo esc_attr( $counter_tag );?> class="counter <?php echo esc_attr(implode(' ', $counter_classes)); ?>">
	<?php if(!empty($counter_prefix)): ?><span class="counter-prefix"><?php echo esc_html($counter_prefix); ?></span><?php endif; ?><span class="animate-number" data-value="<?php echo esc_attr( $counter_range );?>" <?php echo wp_kses( $animation_duration, array() ); ?>>0</span><?php if(!empty($counter_postfix)): ?><span class="counter-postfix"><?php echo esc_html($counter_postfix); ?></span><?php endif; ?>
</<?php echo esc_attr( $counter_tag );?>>
<?php
};
