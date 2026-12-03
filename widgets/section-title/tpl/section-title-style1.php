<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<div class="tm-sc-section-title section-title <?php if( !empty($classes) ) echo esc_attr(implode(' ', $classes)); ?>">
	<div class="title-wrapper">
		
		<?php if( $sub_title_position == 'above-title' ) include('sub-title.php'); ?>
		<?php include('title.php');?>
		<?php if( $sub_title_position == 'below-title' ) include('sub-title.php'); ?>
		<?php include('paragraph.php');?>
	</div>
</div><?php
};
