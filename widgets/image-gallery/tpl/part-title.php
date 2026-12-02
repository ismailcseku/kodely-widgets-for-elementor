<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if( !empty( $title ) ) : ?>
<div class="gallery-bottom-wrapper">
	<<?php echo esc_attr( $title_tag );?> class="title">
		<?php echo wp_kses_post( $title ); ?>
	</<?php echo esc_attr( $title_tag );?>>
</div>
<?php endif; ?>
<?php
};
