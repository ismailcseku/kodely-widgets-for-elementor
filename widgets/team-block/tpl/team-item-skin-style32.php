<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Team Block Style32 (Digiora current theme1) -->
<?php $team_item['settings'] = $settings; ?>
<?php
$team_item['title_tag'] = $title_tag;
$team_item['subtitle_tag'] = $subtitle_tag;
?>
<div class="team-current-theme1 team-item">
	<div class="inner-block">
		<div class="image-block">
			<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false ); ?>
			<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false ); ?>
		</div>
		<div class="content-block">
			<?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false ); ?>
			<?php kodely_widgets_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false ); ?>
			<?php kodely_widgets_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false ); ?>
		</div>
	</div>
</div>
<?php
};
