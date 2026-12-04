<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>

	<?php if ( $show_featured_image == 'yes' ) : ?>
	<div class="entry-header">
		<?php kodely_widgets_get_post_thumbnail( $post_format, $featured_image_size ); ?>
	</div>
	<?php endif; ?><?php
};
