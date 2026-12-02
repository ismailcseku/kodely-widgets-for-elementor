<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
$features_item['settings'] = $settings;
$features_item['title_tag'] = $title_tag;
$features_item['subtitle_tag'] = $subtitle_tag;
$features_link = $features_item['features_link'];
$target = ($features_link && $features_link['is_external']) ? ' target="_blank"' : '';
$url = ($features_link && $features_link['url']) ? $features_link['url'] : '';
?>
<div class="features-block-style14">
  <div class="inner">
    <div class="shape"></div>
    <div class="icon">
      <?php kodely_widgets_get_shortcode_template_part('icon-type', $features_item['icon_type'], 'features-block/tpl', $features_item, false); ?>
    </div>
    <?php kodely_widgets_get_shortcode_template_part('part-title', null, 'features-block/tpl', $features_item, false); ?>
    <div class="features-details">
      <?php kodely_widgets_get_shortcode_template_part('part-content', null, 'features-block/tpl', $features_item, false); ?>
    </div>
    <?php if ( ! empty( $show_view_details_button ) && 'yes' === $show_view_details_button ) : ?>
      <?php kodely_widgets_get_shortcode_template_part('button', null, 'features-block/tpl', $features_item, false); ?>
    <?php endif; ?>
  </div>
</div>
<?php
};
