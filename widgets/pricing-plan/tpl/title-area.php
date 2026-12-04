<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

			<div class="pricing-plan-title-area">
				<?php if ( $title ) { ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'title', null, 'pricing-plan/tpl', $settings, false );?>
				<?php } ?>
				<?php if ( $sub_title ) { ?>
				<?php \kodely_widgets_get_shortcode_template_part( 'subtitle', null, 'pricing-plan/tpl', $settings, false );?>
				<?php } ?>
			</div><?php
};
