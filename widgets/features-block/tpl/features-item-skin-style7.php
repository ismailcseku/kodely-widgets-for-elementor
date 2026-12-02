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
$first_letter_title = substr($features_item['title'], 0, 1);
?>

<div class="features-block-style7">
  <div class="inner-block">
    <div class="image">
      <?php kodely_widgets_get_shortcode_template_part( 'part-featured-image', null, 'features-block/tpl', $features_item, false );?>
    </div>
    <div class="title-box">
      <div class="icon">
        <?php kodely_widgets_get_shortcode_template_part( 'icon-type', $features_item['icon_type'], 'features-block/tpl', $features_item, false );?>
      </div>
      <?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'features-block/tpl', $features_item, false );?>
    </div>
    <div class="content-box">
      <div class="inner-box">
        <div class="text"><?php kodely_widgets_get_shortcode_template_part( 'part-content', null, 'features-block/tpl', $features_item, false );?></div>
      </div>
    </div>
  </div>
</div>
<?php
};
