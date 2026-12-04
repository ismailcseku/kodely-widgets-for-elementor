<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
?>
<!-- News Block -->
<div class="blog-item-current-style4">
  <div class="inner-box">
    <div class="entry-header">
      <div class="thumb">
        <?php kodely_widgets_get_post_thumbnail( $post_format, $featured_image_size ); ?>
        <?php kodely_widgets_get_post_thumbnail( $post_format, $featured_image_size ); ?>
      </div>

      <?php if ( $show_post_meta == 'yes' ) : ?>
        <?php
          $post_meta_options_array = explode(',', $post_meta_options);
          if ( in_array( $show_post_meta_over_featured_image, $post_meta_options_array ) ) {
            ?>
            <div class="post-single-meta">
              <?php kodely_widgets_post_shortcode_single_meta( $show_post_meta_over_featured_image ); ?>
            </div>
            <?php
          }
        ?>
		  <?php endif; ?>
    </div>
    <div class="entry-content">

      <?php if ( $show_post_meta == 'yes' ) : ?>
        <?php kodely_widgets_post_shortcode_meta( $post_meta_options, array( $show_post_meta_over_featured_image ) ); ?>
      <?php endif; ?>

      <?php if ( $show_title == 'yes' ) : ?>
        <?php the_title( '<'.esc_attr( $title_tag ).' class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></'.esc_attr( $title_tag ).'>' ); ?>
      <?php endif; ?>

      <?php if ( $show_excerpt == 'yes' ) : ?>
        <div class="post-excerpt">
          <?php if ( empty($excerpt_length) ) { ?>
            <?php kodely_widgets_get_excerpt(); ?>
          <?php } else { ?>
            <?php kodely_widgets_get_excerpt($excerpt_length); ?>
          <?php } ?>
        </div>
      <?php endif; ?>

      <?php if ( $show_view_details_button == 'yes' ) : ?>
        <?php \kodely_widgets_get_cpt_shortcode_template_part( 'button', null, 'blog/tpl/post-format', $settings, false );?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php
};
