<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Team Block Style5-->
<?php $team_item['settings'] = $settings; ?>
<div class="team-skin-style30">
  <div class="team-inner">
    <div class="team-media team-thumb">
      <?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false );?>
      <div class="staff-social-links">
        <?php kodely_widgets_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false );?>
      </div>
    </div>
    <div class="team-content">
      <?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false );?>
      <?php kodely_widgets_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false );?>
      <?php kodely_widgets_get_shortcode_template_part( 'part-short-bio', null, 'team-block/tpl', $team_item, false );?>
    </div>
  </div>
</div>
<?php
};
