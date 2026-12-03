<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<div class="title-wrapper">
<?php if(isset($subtitle) && !empty($subtitle)) { ?>
<<?php echo esc_attr( $subtitle_tag );?> class="subtitle"><?php echo wp_kses_post( $subtitle ); ?></<?php echo esc_attr( $subtitle_tag );?>>
<?php } ?>

<<?php echo esc_attr( $title_tag );?> class="title <?php echo esc_attr(implode(' ', $title_classes)); ?>"><?php echo wp_kses_post( $title ); ?></<?php echo esc_attr( $title_tag );?>>
</div><?php
};
