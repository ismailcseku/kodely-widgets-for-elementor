<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
$features_item['settings'] = $settings; ?>
<?php
$features_item['title_tag'] = $title_tag;
$features_item['subtitle_tag'] = $subtitle_tag;
?>

<div class="features-block-style9">
	<div class="inner-block">
		<div class="icon-block">
			<?php kodely_widgets_get_shortcode_template_part( 'icon-type', $features_item['icon_type'], 'features-block/tpl', $features_item, false );?>
		</div>
		<div class="content-block">
			<?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'features-block/tpl', $features_item, false );?>
			<div class="text">
				<?php kodely_widgets_get_shortcode_template_part( 'part-content', null, 'features-block/tpl', $features_item, false );?>
			</div>
		</div>
		<div class="shape-1">
			<img src="<?php echo esc_url( KODELY_WIDGETS_ASSETS_URI . '/images/current-theme/features-block-style9-shape.png' ); ?>" alt="<?php esc_attr_e( 'Shape', 'kodely-widgets-for-elementor' ); ?>">
		</div>
	</div>
</div>
<?php
};
