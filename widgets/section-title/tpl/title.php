<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
	<<?php echo esc_attr( $title_tag );?> class="title <?php echo esc_attr(implode(' ', $title_classes)); ?>" <?php echo wp_kses_post( $title_mouse_helper ); ?>>

		<?php if ( $title_text ) { ?>
		<span class="title-part1 <?php echo esc_attr(implode(' ', $title_part1_classes)); ?>"><?php echo wp_kses_post( $title_text ); ?></span>
		<?php } ?>

		<?php
			foreach (  $title_list as $kodely_widgets_item ) {
				$kodely_widgets_title_part_classes = array();
				$kodely_widgets_title_part_classes[] = 'elementor-repeater-item-' . esc_attr( $kodely_widgets_item['_id'] );
				if( $kodely_widgets_item['title_other_slide_animation'] == 'yes' ) {
					$kodely_widgets_title_part_classes[] = 'tm-onappear-slide-animation';
				}
				?>




				<?php

				if( isset( $kodely_widgets_item['cursor_mouseover_image']['id'] ) && !empty( $kodely_widgets_item['cursor_mouseover_image']['id'] ) ) {
				$kodely_widgets_img = '<img src="' . esc_url( $kodely_widgets_item['cursor_mouseover_image']['url'] ) . '" alt="">';

				?>
				<a href="<?php if( $kodely_widgets_item['link_url'] ) { echo esc_url( $kodely_widgets_item['link_url'] ); } ?>" class="tm-floating-cursor-image-item" data-cursor-image="<?php echo esc_attr( $kodely_widgets_img );?>">
					<span class="<?php echo esc_attr(implode(' ', $kodely_widgets_title_part_classes)); ?>"><?php echo esc_html( $kodely_widgets_item['title_other_text'] );?></span>
				</a>
				<?php } else if( $kodely_widgets_item['link_url'] ) { ?>
				<a href="<?php echo esc_url( $kodely_widgets_item['link_url'] ); ?>">
					<span class="<?php echo esc_attr(implode(' ', $kodely_widgets_title_part_classes)); ?>"><?php echo esc_html( $kodely_widgets_item['title_other_text'] );?></span>
				</a>
				<?php } else { ?>
				<span class="<?php echo esc_attr(implode(' ', $kodely_widgets_title_part_classes)); ?>"><?php echo esc_html( $kodely_widgets_item['title_other_text'] );?></span>
				<?php } ?>
			<?php } ?>

	</<?php echo esc_attr( $title_tag );?>>
	<div class="title-seperator-line"></div>
