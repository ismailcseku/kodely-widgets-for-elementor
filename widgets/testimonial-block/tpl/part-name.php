<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if ( $settings['show_author_name'] == 'yes' ) { ?>
	<?php if( !empty( $name ) ) : ?>
	<<?php echo esc_attr( $name_tag );?> class="testimonial-name">
		<?php echo esc_html( $name ); ?>
	</<?php echo esc_attr( $name_tag );?>>
	<?php endif; ?>
<?php } ?>
<?php
};
