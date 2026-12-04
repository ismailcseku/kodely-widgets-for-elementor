<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="each-logo">
	<?php
		$kodely_widgets_logo_id  = ( isset( $clients_logo['logo']['id'] ) && $clients_logo['logo']['id'] ) ? $clients_logo['logo']['id'] : 0;
		$kodely_widgets_logo     = $kodely_widgets_logo_id ? wp_get_attachment_image_src( $kodely_widgets_logo_id, 'full' ) : false;
		$kodely_widgets_logo_url = ( isset( $clients_logo['logo']['url'] ) ) ? $clients_logo['logo']['url'] : '';
		$kodely_widgets_link     = ( isset( $clients_logo['logo_url'] ) ) ? $clients_logo['logo_url'] : '';
		$kodely_widgets_target   = ( isset( $clients_logo['link_target'] ) ) ? $clients_logo['link_target'] : '';
		if ( empty( $kodely_widgets_logo[0] ) && $kodely_widgets_logo_url ) {
			$kodely_widgets_logo = array( $kodely_widgets_logo_url, '', '' );
		}
		if ( ! empty( $kodely_widgets_logo[0] ) ) {
			if ( $kodely_widgets_link ) {
				echo '<a href="' . esc_url( $kodely_widgets_link ) . '" target="' . esc_attr( $kodely_widgets_target ) . '">';
			}
			echo '<img class="thumb" src="' . esc_url( $kodely_widgets_logo[0] ) . '" width="' . esc_attr( $kodely_widgets_logo[1] ) . '" height="' . esc_attr( $kodely_widgets_logo[2] ) . '" alt="">';
			if ( isset( $rollover_effect ) && 'yes' === $rollover_effect ) {
				echo '<img class="thumb-hover" src="' . esc_url( $kodely_widgets_logo[0] ) . '" width="' . esc_attr( $kodely_widgets_logo[1] ) . '" height="' . esc_attr( $kodely_widgets_logo[2] ) . '" alt="">';
			}
			if ( $kodely_widgets_link ) {
				echo '</a>';
			}
		}
	?>
</div>