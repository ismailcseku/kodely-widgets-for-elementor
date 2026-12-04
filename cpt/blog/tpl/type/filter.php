<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

	<?php if ( $show_cat_filter == 'yes' ) : ?>
	<?php
		$kodely_widgets_filters = array();
		while ( $the_query->have_posts() ) :
			$the_query->the_post();
			$kodely_widgets_terms = wp_get_post_terms( get_the_ID(), 'category', array( 'fields' => 'all' ) );
			if ( ! empty( $kodely_widgets_terms ) && ! is_wp_error( $kodely_widgets_terms ) ) {
				foreach ( $kodely_widgets_terms as $kodely_widgets_term ) {
					$kodely_widgets_filters[ $kodely_widgets_term->slug ] = $kodely_widgets_term->name;
				}
			}
		endwhile;
		wp_reset_postdata();
		$kodely_widgets_filters = array_unique( $kodely_widgets_filters );
	?>
	<div class="isotope-layout-filter <?php echo esc_attr( $cat_filter_style ); ?>" data-link-with="<?php echo esc_attr( $holder_id ); ?>">
		<a href="#" class="active" data-filter="*"><?php echo esc_html__( 'All', 'kodely-widgets-for-elementor' ); ?></a>
		<?php if ( ! empty( $kodely_widgets_filters ) ) { foreach ( $kodely_widgets_filters as $kodely_widgets_slug => $kodely_widgets_name ) { ?>
		<a href="#<?php echo esc_attr( $kodely_widgets_slug ); ?>" class="" data-filter=".<?php echo esc_attr( $kodely_widgets_slug ); ?>"><?php echo esc_html( $kodely_widgets_name ); ?></a>
		<?php } } ?>
	</div>
	<?php endif; ?>
