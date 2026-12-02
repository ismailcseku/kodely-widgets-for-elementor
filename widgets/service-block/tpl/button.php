<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<div class="btn-view-details">
    <a
      <?php if ( ! empty( $feature_link['is_external'] ) ) : ?> target="_blank"<?php endif; ?>
      href="<?php echo esc_url( $feature_link['url'] );?>" aria-label="Read More"
      class="btn">
      <?php echo esc_html( $settings['view_details_button_text']  ); ?>
    </a>
</div>
<?php
};
