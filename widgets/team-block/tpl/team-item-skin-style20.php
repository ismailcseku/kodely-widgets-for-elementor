<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Team Block Style1-->
<?php $team_item['settings'] = $settings; ?>
<?php
$team_item['title_tag'] = $title_tag;
$team_item['subtitle_tag'] = $subtitle_tag;
$feature_link = $team_item['feature_link'];
$target = ($feature_link && $feature_link['is_external']) ? ' target="_blank"' : '';
$url = ($feature_link && $feature_link['url']) ? $feature_link['url'] : '';
?>
<div class="team-skin-style20">
	<div class="team-content content">
		<div class="team-content title-area">
      <?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false );?>
      <?php kodely_widgets_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false );?>
		</div>
		<a href="<?php echo esc_url($feature_link['url']); ?>" class="arrow-icon">
			<i class="fa fa-arrow-right"></i>
		</a>
	</div>
	<div class="team-media image-wrap">
		<div class="image-shape"></div>
		<div class="team-media image">
			<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false );?>
		</div>
	</div>
  <?php kodely_widgets_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false );?>
</div>
<?php
};
