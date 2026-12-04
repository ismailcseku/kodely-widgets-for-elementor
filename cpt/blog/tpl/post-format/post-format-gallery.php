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
	<?php \kodely_widgets_get_cpt_shortcode_template_part( 'each-item', $settings['_skin'], 'blog/tpl/design-style', $settings, false ); ?>
	<div class="clearfix"></div>
</article><?php
};
