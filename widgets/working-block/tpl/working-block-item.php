<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Features Block Style1-->
<?php $working_item['settings'] = $settings; ?>
<div class="working-block-style1">
  <div class="inner-box">
    <?php \kodely_widgets_get_shortcode_template_part( 'icon-type', $working_item['icon_type'], 'working-block/tpl', $working_item, false );?>
    <?php \kodely_widgets_get_shortcode_template_part( 'part-count', null, 'working-block/tpl', $working_item, false );?>
    <div class="content">
      <?php \kodely_widgets_get_shortcode_template_part( 'part-title', null, 'working-block/tpl', $working_item, false );?>
    </div>
  </div>
</div><?php
};
