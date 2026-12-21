<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- award Block Style1 -->
<div class="award-block-current-item-style1">
  <div class="inner-block">
    <div class="icon-box">
      <span class="year"><?php echo esc_html( isset( $award_item['year'] ) ? $award_item['year'] : '' ); ?></span>
      <div class="icon">
        <?php \kodely_widgets_get_shortcode_template_part( 'part-featured-image', null, 'award-block/tpl', $award_item, false ); ?>
      </div>
    </div>
    <div class="content-box">
      <?php \kodely_widgets_get_shortcode_template_part( 'title', null, 'award-block/tpl', $award_item, false ); ?>
      <?php \kodely_widgets_get_shortcode_template_part( 'content', null, 'award-block/tpl', $award_item, false ); ?>
    </div>
  </div>
</div>
<?php
};
