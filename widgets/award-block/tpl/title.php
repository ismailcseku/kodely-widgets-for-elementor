<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<?php
	$feature_link = isset( $feature_link ) ? $feature_link : array();
	$title_tag    = ! empty( $title_tag ) ? $title_tag : 'h4';
	$target       = ( ! empty( $feature_link['is_external'] ) ) ? ' target="_blank"' : '';
	$url          = ( ! empty( $feature_link['url'] ) ) ? $feature_link['url'] : '';
?>

	<?php if ( ! empty( $title ) ) : ?>
	<<?php echo esc_attr( $title_tag ); ?> class="award-title">
		<?php if ( ! empty( $url ) ) : ?>
		<a
			<?php echo $target; ?>
			href="<?php echo esc_url( $url ); ?>">
			<?php echo esc_html( $title ); ?>
		</a>
		<?php else : ?>
			<?php echo esc_html( $title ); ?>
		<?php endif; ?>
	</<?php echo esc_attr( $title_tag ); ?>>
	<?php endif; ?>
<?php
};
