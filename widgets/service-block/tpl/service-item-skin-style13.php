<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Service Block Style5-->
<?php
$service_item['settings'] = $settings;
$service_item['title_tag'] = $title_tag;
$service_item['subtitle_tag'] = $subtitle_tag;
$feature_link = $service_item['feature_link'];
$count = $service_item['count'];
$target = ( $feature_link && $feature_link['is_external'] ) ? ' target="_blank"' : '';
$url = ( $feature_link && $feature_link['url'] ) ? $feature_link['url'] : '';
?>
  <div class="service-block service-block-style13">
    <div class="inner-box">
      <figure class="image-two">
        <?php kodely_widgets_get_shortcode_template_part( 'part-featured-image', null, 'service-block/tpl', $service_item, false );?>
      </figure>
      <div class="content-box-hover">
        <div class="content-box">
          <div class="icon-box">
            <?php kodely_widgets_get_shortcode_template_part( 'icon-type', $service_item['icon_type'], 'service-block/tpl', $service_item, false );?>
          </div>
          <?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'service-block/tpl', $service_item, false );?>
          <?php kodely_widgets_get_shortcode_template_part( 'part-content', null, 'service-block/tpl', $service_item, false );?>
          <?php if ( $show_view_details_button == 'yes' ) : ?>
            <a class="read-more" href="<?php echo esc_url( $url );?>">
              <i class="ei ei-arrow-right"></i>
            </a>
          <?php endif; ?>
        </div>
        <div class="image-box">
          <figure class="image">
            <?php kodely_widgets_get_shortcode_template_part( 'part-featured-image', null, 'service-block/tpl', $service_item, false );?>
          </figure>
        </div>
      </div>
       <div class="shape-style1">
      </div>
    </div>
  </div>
<?php
};
