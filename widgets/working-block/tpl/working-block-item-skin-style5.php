<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Working Process Block Style5 (Digiora style1) -->
<?php $working_item['settings'] = $settings; ?>
<div class="working-block-style5">
	<div class="inner-block">
		<div class="counter">
			<span><?php \kodely_widgets_get_shortcode_template_part( 'part-count', null, 'working-block/tpl', $working_item, false ); ?></span>
		</div>
		<div class="content-box">
			<?php \kodely_widgets_get_shortcode_template_part( 'part-title', null, 'working-block/tpl', $working_item, false ); ?>
			<?php \kodely_widgets_get_shortcode_template_part( 'part-content', null, 'working-block/tpl', $working_item, false ); ?>
			<div class="line"></div>
		</div>
	</div>
</div>
<?php
};
