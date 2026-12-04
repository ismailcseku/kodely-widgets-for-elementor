<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Testimonial Block Style1-->
<?php
$testimonial_item['settings'] = $settings;
$testimonial_item['name_tag'] = $name_tag;
$testimonial_item['position_tag'] = $position_tag;
$testimonial_item['title_tag'] = $title_tag;
?>
<div class="testimonial-block testimonial-block-style1">
	<div class="quote-icon">
		<?php
		$kodely_widgets_icon_src = '';
		$kodely_widgets_icon_alt = '';
		if ( ! empty( $settings['icon_type'] ) && 'image' === $settings['icon_type'] && ! empty( $settings['icon_image']['id'] ) ) {
			$kodely_widgets_icon = wp_get_attachment_image_src( $settings['icon_image']['id'], 'full' );
			if ( is_array( $kodely_widgets_icon ) && ! empty( $kodely_widgets_icon[0] ) ) {
				$kodely_widgets_icon_src = $kodely_widgets_icon[0];
				$kodely_widgets_icon_alt = (string) get_post_meta( $settings['icon_image']['id'], '_wp_attachment_image_alt', true );
			} elseif ( ! empty( $settings['icon_image']['url'] ) ) {
				$kodely_widgets_icon_src = $settings['icon_image']['url'];
			}
		}
		?>
		<?php if ( '' !== $kodely_widgets_icon_src ) : ?>
			<img src="<?php echo esc_url( $kodely_widgets_icon_src ); ?>" alt="<?php echo esc_attr( $kodely_widgets_icon_alt ); ?>">
		<?php elseif ( !empty( $settings['icon_type'] ) && $settings['icon_type'] == 'icon' && !empty( $settings['icon'] ) && !empty( $settings['icon']['value'] ) ) : ?>
			<?php \Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' , 'class' => 'icon' ] ); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( KODELY_WIDGETS_ASSETS_URI . '/images/icons/quote.png' ); ?>" alt="<?php esc_attr_e( 'Quote Icon', 'kodely-widgets-for-elementor' ); ?>">
		<?php endif; ?>
	</div>
	<p class="author-text">
		<?php kodely_widgets_get_shortcode_template_part( 'part-author-text', null, 'testimonial-block/tpl', $testimonial_item, false ); ?>
	</p>
	<div class="client-info">
		<div class="client-img">
			<?php kodely_widgets_get_shortcode_template_part( 'part-thumb', null, 'testimonial-block/tpl', $testimonial_item, false );?>
		</div>
		<div class="info-content">
			<?php kodely_widgets_get_shortcode_template_part( 'part-name', null, 'testimonial-block/tpl', $testimonial_item, false );?>
			<?php kodely_widgets_get_shortcode_template_part( 'part-position', null, 'testimonial-block/tpl', $testimonial_item, false );?>
		</div>
	</div>
</div>
<?php
};
