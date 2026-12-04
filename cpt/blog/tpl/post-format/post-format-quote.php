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
<article <?php post_class(); ?>>
	<div class="quote-content">
		<?php do_action( 'kodely_widgets_blog_post_entry_header_start' ); ?>
		<?php kodely_widgets_get_post_thumbnail( $post_format, $featured_image_size ); ?>
		<?php do_action( 'kodely_widgets_blog_post_entry_header_end' ); ?>
	</div>
</article><?php
};
