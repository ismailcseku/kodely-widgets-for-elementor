<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
	$settings['settings'] = $settings;
	if ( $slider_items_array ) :
		?>
	<div class="tm-twentytwenty-slider tm-twentytwenty-slider-basic">
		<!-- Isotope Gallery Grid -->
		<div id="<?php echo esc_attr( $holder_id ) ?>" class="feature-layout clearfix">
				<!-- the loop -->
				<?php foreach (  $slider_items_array as $slider_items ) { ?>
					<?php $settings['slider_items'] = $slider_items; ?>
					<?php kodely_widgets_get_shortcode_template_part( 'before-after-slider', null, 'before-after-slider/tpl', $settings, false ); ?>
				<?php } ?>
				<!-- end of the loop -->
		</div>
		<?php wp_reset_postdata(); ?>
	</div>

<?php else : ?>
	<?php kodely_widgets_no_posts_match_criteria_text(); ?>
<?php endif;
};
