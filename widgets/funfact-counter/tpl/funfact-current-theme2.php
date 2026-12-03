<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<?php $settings['settings'] = $settings;?>
<div class="funfact-current-theme-style2">
	<div class="funfact-inner">
		<div class="icon">
			<?php if ( $show_icon_image == 'yes' ) : ?>
				<?php kodely_widgets_get_widgetcore_template_part( 'icon-type', $icon_type, 'funfact-counter/tpl', $settings, false );?>
			<?php endif; ?>
		</div>
		<div class="content">
			<?php if ( $show_counter == 'yes' ) : ?>
				<?php kodely_widgets_get_widgetcore_template_part( 'counter', null, 'funfact-counter/tpl', $settings, false );?>
			<?php endif; ?>
			<?php if ( $show_title == 'yes' ) : ?>
			<?php kodely_widgets_get_widgetcore_template_part( 'title', null, 'funfact-counter/tpl', $settings, false );?>
		<?php endif; ?>
		</div>
	</div>
</div>
<?php
};
