<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

			<?php if ( !empty($footer_hint_text) ) { ?>
				<div class="footer-hint-text"><?php echo esc_html( $footer_hint_text ); ?></div>
			<?php } ?>
<?php
};
