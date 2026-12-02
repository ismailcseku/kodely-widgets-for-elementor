<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if ( $settings['show_features_list'] == 'yes' ) { ?>
		<?php echo wp_kses( $service_list, 'post' ); ?>
<?php } ?>
<?php
};
