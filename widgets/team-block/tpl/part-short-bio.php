<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if ( $settings['show_short_bio'] == 'yes' ) : ?>
	<div class="team-short-bio"><?php echo wp_kses( $short_bio, 'post' ); ?></div>
<?php endif; ?>
<?php
};
