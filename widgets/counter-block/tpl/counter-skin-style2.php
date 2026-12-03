<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- Counter block-->
<?php $settings['settings'] = $settings;?>
<?php
$animation = "";
$animation_delay = "";
if(isset($wow_appear_animation) && !empty($wow_appear_animation)) {
	$animation = $wow_appear_animation;
}
if(isset($wow_animation_delay) && !empty($wow_animation_delay)) {
	$animation_delay = $wow_animation_delay . 'ms';
}

$image = array( '' );
if ( ! empty( $skin_style1_featured_image['id'] ) ) {
	$src = wp_get_attachment_image_src( $skin_style1_featured_image['id'], 'full' );
	if ( ! empty( $src[0] ) ) {
		$image = $src;
	}
}
//if empty then use this default image
if( empty($image[0])) {
  $image[0] = KODELY_WIDGETS_ASSETS_URI . '/images/current-theme/pattern-1.png';
}
?>

<div class="counter-item counter-item-style2 mascot-counter <?php echo esc_attr($animation);?>" data-wow-delay="<?php echo esc_attr($animation_delay);?>">
  <div class="inner-block">
    <div class="content">
      <?php kodely_widgets_get_shortcode_template_part( 'title', null, 'counter-block/tpl', $settings, false );?>
    </div>
    <div class="title-box">
      <div class="count-box">
        <?php kodely_widgets_get_shortcode_template_part( 'counter', null, 'counter-block/tpl', $settings, false );?>
      </div>
    </div>
  </div>
</div><?php
};
