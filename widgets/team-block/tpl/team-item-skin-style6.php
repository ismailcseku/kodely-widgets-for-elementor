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
<?php
$team_item['title_tag'] = $title_tag;
$team_item['subtitle_tag'] = $subtitle_tag;
?>
<div class="team-skin-style6">
		<div class="team-media image-box">
			<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'team-block/tpl', $team_item, false );?>
		</div>
		<div class="team-content">
			<div class="team-information">
			<?php kodely_widgets_get_shortcode_template_part( 'part-subtitle', null, 'team-block/tpl', $team_item, false );?>
				<?php kodely_widgets_get_shortcode_template_part( 'part-title', null, 'team-block/tpl', $team_item, false );?>
			</div>
			<div class="share-option">
				<div class="share-link">
					<span class="team-share fa fa-share-alt"></span>
				</div>
				<div class="team-social">
        	<?php kodely_widgets_get_shortcode_template_part( 'part-social-links', null, 'team-block/tpl', $team_item, false );?>
				</div>
			</div>
		</div>
	</div>
<?php
};
