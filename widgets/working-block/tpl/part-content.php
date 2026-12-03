<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<?php if ( $settings['show_paragraph'] == 'yes' ) { ?>
<div class="working-details"><?php echo wp_kses( $content, 'post' ); ?></div>
<?php } ?><?php
};
