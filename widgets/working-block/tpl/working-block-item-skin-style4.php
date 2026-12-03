<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Working Block Style2-->
<?php $working_item['settings'] = $settings; ?>
  <div class="working-block-style4">
    <div class="head">
      <div class="image">
        <?php \kodely_widgets_get_shortcode_template_part( 'part-featured-image', null, 'working-block/tpl', $working_item, false );?>
      </div>
      <?php \kodely_widgets_get_shortcode_template_part( 'part-count', null, 'working-block/tpl', $working_item, false );?>
    </div>
    <div class="content">
      <?php \kodely_widgets_get_shortcode_template_part( 'part-title', null, 'working-block/tpl', $working_item, false );?>
      <?php \kodely_widgets_get_shortcode_template_part( 'part-content', null, 'working-block/tpl', $working_item, false );?>
    </div>
  </div><?php
};
