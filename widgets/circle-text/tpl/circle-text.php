<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}

	$kodely_widgets_center_type = isset( $center_content_type ) ? $center_content_type : 'icon';
	$kodely_widgets_circle_id   = 'kodely-circle-path-' . wp_unique_id();
	?>
<div class="tm-circle-text animate-2<?php echo ( 'video' === $kodely_widgets_center_type ) ? ' lightgallery-lightbox' : ''; ?>">
		<div class="icon">
			<?php
			switch ( $kodely_widgets_center_type ) {
				case 'text':
					if ( isset( $inner_text ) && '' !== $inner_text ) {
						echo '<span class="inner-text">' . esc_html( $inner_text ) . '</span>';
					}
					break;

				case 'video':
					if ( isset( $popup_video_url ) && '' !== $popup_video_url ) {
						echo '<a data-lightbox="iframe" href="' . esc_url( $popup_video_url ) . '" class="video-popup-link lightgallery-trigger">';
						echo '<i class="ei ei-play"></i>';
						echo '</a>';
					}
					break;

				case 'image':
					$kodely_widgets_image_src = '';
					if ( isset( $thumb_image['id'] ) && $thumb_image['id'] ) {
						$kodely_widgets_image = wp_get_attachment_image_src( $thumb_image['id'], 'full' );
						if ( is_array( $kodely_widgets_image ) ) {
							$kodely_widgets_image_src = $kodely_widgets_image[0];
						}
					} elseif ( ! empty( $thumb_image['url'] ) ) {
						$kodely_widgets_image_src = $thumb_image['url'];
					}
					if ( '' !== $kodely_widgets_image_src ) {
						echo '<img src="' . esc_url( $kodely_widgets_image_src ) . '" alt="' . esc_attr__( 'Image', 'kodely-widgets-for-elementor' ) . '">';
					}
					break;

				case 'icon':
				default:
					if ( isset( $icon ) && is_array( $icon ) ) {
						kodely_widgets_render_icon( $icon );
					}
					break;
			}
			?>
		</div>
		<span>
			<svg width="200" height="200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
				<defs>
					<path id="<?php echo esc_attr( $kodely_widgets_circle_id ); ?>"
						d="M100,100 m-80,0 a80,80 0 1,1 160,0 a80,80 0 1,1 -160,0" />
				</defs>
				<text letter-spacing="6" text-anchor="middle">
					<textPath href="#<?php echo esc_attr( $kodely_widgets_circle_id ); ?>" startOffset="50%">
						<?php echo esc_html( isset( $circle_text_title ) ? $circle_text_title : '' ); ?>
					</textPath>
				</text>
			</svg>
		</span>
</div>
	<?php
};
