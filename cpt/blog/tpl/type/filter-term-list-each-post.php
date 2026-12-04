<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
	$kodely_widgets_term_slugs = wp_get_post_terms( get_the_ID(), 'category', array( 'fields' => 'slugs' ) );
	if ( is_wp_error( $kodely_widgets_term_slugs ) ) {
		$kodely_widgets_term_slugs = array();
	}
	$kodely_widgets_term_slugs_string = implode( ' ', $kodely_widgets_term_slugs );

	$kodely_widgets_masonry_class = 'tm-masonry-default';
	if ( isset( $use_masonry_tiles_featured_image_size ) && 'yes' === $use_masonry_tiles_featured_image_size && isset( $settings['display_type'] ) && 'masonry-tiles' !== $settings['display_type'] ) {
		$kodely_widgets_masonry_class = '';
	}
