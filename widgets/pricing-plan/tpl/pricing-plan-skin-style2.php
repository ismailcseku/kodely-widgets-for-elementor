<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Pricing Block Style1-->
<?php $settings['settings'] = $settings;?>
<div class="tm-sc-pricing-plan <?php if( !empty($classes) ) echo esc_attr(implode(' ', $classes)); ?> pricing-plan-skin-style2">
	<div class="pricing-plan-inner-wrapper">
		<div class="pricing-plan-inner">
			<div class="pricing-plan-head">
			<?php \kodely_widgets_get_shortcode_template_part( 'thumb', $icon_type, 'pricing-plan/tpl', $settings, false );?>
			</div>
			<div class="pricing-plan-content">
				<?php if ( $title ) { ?>
					<div class="pricing-plan-title-area">
						<?php \kodely_widgets_get_shortcode_template_part( 'title', null, 'pricing-plan/tpl', $settings, false );?>
					</div>
				<?php } ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'pricing', null, 'pricing-plan/tpl', $settings, false );?>
				<?php if ( $sub_title ) { ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'subtitle', null, 'pricing-plan/tpl', $settings, false );?>
				<?php } ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'content', null, 'pricing-plan/tpl', $settings, false );?>
			</div>
			<?php if( in_array('has-label', $classes) ) { ?>
				<span class="pricing-plan-label"><?php echo esc_html( $label_text ); ?></span>
			<?php } ?>
			<div class="pricing-plan-footer">
				<?php if ( $show_view_details_button == 'yes' ) : ?>
					<?php \kodely_widgets_get_shortcode_template_part( 'button', null, 'pricing-plan/tpl', $settings, false );?>
				<?php endif; ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'footer-hint-text', null, 'pricing-plan/tpl', $settings, false );?>
			</div>
		</div>
	</div>
</div><?php
};
