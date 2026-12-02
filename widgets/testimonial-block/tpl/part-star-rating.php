<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
 return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
if ( $settings['show_rating'] == 'yes' ) { ?>
<?php
	$rating = $rating['size'];
	if( is_numeric( $rating ) && $rating > 0) {
		if( $rating > 5 ) {
			$rating = 5;
		}
	} else {
		$rating = 0;
	}
?>
<div class="star-rating">
	<span style="width: <?php echo esc_attr( ( $rating / 5 ) * 100 ); ?>%"></span>
</div>
<?php } ?>
<?php
};
