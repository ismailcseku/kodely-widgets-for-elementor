<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Team Block Style1 -->
<?php $team_item['settings'] = $settings; ?>
<?php
$team_item['title_tag'] = $title_tag;
$team_item['subtitle_tag'] = $subtitle_tag;
?>
<div class="team-skin-style1">
	<div class="team-media">
		<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false ); ?>
		<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false ); ?>
	</div>
	<div class="team-content">
		<?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false ); ?>
		<?php kodely_widgets_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false ); ?>
		<?php kodely_widgets_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false ); ?>
		<span class="team-share fa fa-share-alt" aria-hidden="true"></span>
	</div>
</div>
<?php
};
