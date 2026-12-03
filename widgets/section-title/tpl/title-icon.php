<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$kodely_widgets_image = ! empty( $title_icon['id'] ) ? wp_get_attachment_image_src( $title_icon['id'], 'full' ) : false;
if ( ! empty( $kodely_widgets_image[0] ) ) :
	?>
<img class="title-icon" src="<?php echo esc_url( $kodely_widgets_image[0] ); ?>" alt="<?php esc_attr_e( 'icon', 'kodely-widgets-for-elementor' ); ?>">
	<?php
endif;