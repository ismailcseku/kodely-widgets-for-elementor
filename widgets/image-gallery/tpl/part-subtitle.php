<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if( !empty( $subtitle ) ) : ?>
<div class="gallery-bottom-wrapper">
	<<?php echo esc_attr( $subtitle_tag );?> class="sub-title">
		<?php echo wp_kses_post( $subtitle ); ?>
	</<?php echo esc_attr( $subtitle_tag );?>>
</div>
<?php endif; ?>
<?php
};
