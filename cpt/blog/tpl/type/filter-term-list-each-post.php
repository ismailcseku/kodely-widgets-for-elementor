<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php
	$term_slugs_list = wp_get_post_terms( get_the_ID(), 'category', array("fields" => "slugs") );
	// Handle potential WP_Error
	if ( is_wp_error( $term_slugs_list ) ) {
		$term_slugs_list = array();
	}
	$term_slugs_list_string = implode( ' ', $term_slugs_list );


	$kodely_widgets_masonry_class = 'tm-masonry-default';
	if ( isset( $use_masonry_tiles_featured_image_size ) && 'yes' === $use_masonry_tiles_featured_image_size && isset( $settings['display_type'] ) && 'masonry-tiles' !== $settings['display_type'] ) {
		$kodely_widgets_masonry_class = '';
	}
	$masonry_tiles_image_size_class = $kodely_widgets_masonry_class;
?>