<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<?php $settings['settings'] = $settings; ?>
<div class="tm-sc-pricing-plan <?php if ( ! empty( $classes ) ) echo esc_attr( implode( ' ', $classes ) ); ?> pricing-plan-skin-style1">
	<div class="pricing-plan-inner-wrapper">
		<?php if ( ! empty( $classes ) && in_array( 'has-label', $classes, true ) ) { ?>
			<span class="pricing-plan-label"><?php echo esc_html( $label_text ); ?></span>
		<?php } ?>
		<div class="pricing-plan-inner">
			<div class="pricing-plan-head">
				<div class="title-box">
					<?php if ( $title ) { ?>
						<div class="pricing-plan-title-area">
							<?php \kodely_widgets_get_shortcode_template_part( 'title', null, 'pricing-plan/tpl', $settings, false ); ?>
						</div>
					<?php } ?>
					<?php if ( $sub_title ) { ?>
						<?php \kodely_widgets_get_shortcode_template_part( 'subtitle', null, 'pricing-plan/tpl', $settings, false ); ?>
					<?php } ?>
					<?php \kodely_widgets_get_shortcode_template_part( 'thumb', $icon_type, 'pricing-plan/tpl', $settings, false ); ?>
				</div>
				<div class="price-box">
					<?php \kodely_widgets_get_shortcode_template_part( 'pricing', null, 'pricing-plan/tpl', $settings, false ); ?>
				</div>
			</div>
			<?php \kodely_widgets_get_shortcode_template_part( 'content', null, 'pricing-plan/tpl', $settings, false ); ?>
			<?php if ( $show_view_details_button == 'yes' ) : ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'button', null, 'pricing-plan/tpl', $settings, false ); ?>
			<?php endif; ?>
		</div>
	</div>
</div><?php
};
