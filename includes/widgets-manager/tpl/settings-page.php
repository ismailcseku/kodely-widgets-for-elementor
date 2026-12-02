<?php
/**
 * Elementor widgets manager screen.
 *
 * @var Kodely_Widgets_Widgets_Manager $manager
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
$kodely_groups = $manager->get_groups();
$kodely_counts = $manager->get_counts();
?>
<div class="wrap kodely-widgets-manager">

	<h1 class="wp-heading-inline"><?php esc_html_e( 'Widgets Manager', 'kodely-widgets-for-elementor' ); ?></h1>

	<?php if ( ! empty( $_GET['kodely-widgets-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Widget settings saved. The Elementor cache has been cleared.', 'kodely-widgets-for-elementor' ); ?></p>
		</div>
	<?php endif; ?>

	<p class="kodely-widgets-manager__intro">
		<?php esc_html_e( 'Turn off widgets this site does not use. Disabled widgets are not loaded, which keeps the Elementor editor lighter.', 'kodely-widgets-for-elementor' ); ?>
	</p>

	<div class="notice notice-warning inline kodely-widgets-manager__warning">
		<p>
			<strong><?php esc_html_e( 'Important:', 'kodely-widgets-for-elementor' ); ?></strong>
			<?php esc_html_e( 'If a widget is already used on a page and you disable it, that widget will disappear from the page until you switch it back on.', 'kodely-widgets-for-elementor' ); ?>
		</p>
	</div>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="kodely-widgets-manager-form">
		<input type="hidden" name="action" value="<?php echo esc_attr( Kodely_Widgets_Widgets_Manager::NONCE_ACTION ); ?>" />
		<?php wp_nonce_field( Kodely_Widgets_Widgets_Manager::NONCE_ACTION ); ?>

		<div class="kodely-widgets-manager__toolbar">
			<input type="search" id="kodely-widgets-search" class="kodely-widgets-manager__search" placeholder="<?php esc_attr_e( 'Search widgets…', 'kodely-widgets-for-elementor' ); ?>" />

			<div class="kodely-widgets-manager__bulk">
				<button type="button" class="button" data-kodely-bulk="recommended"><?php esc_html_e( 'Use Recommended', 'kodely-widgets-for-elementor' ); ?></button>
				<button type="button" class="button" data-kodely-bulk="enable"><?php esc_html_e( 'Enable All', 'kodely-widgets-for-elementor' ); ?></button>
				<button type="button" class="button" data-kodely-bulk="disable"><?php esc_html_e( 'Disable All', 'kodely-widgets-for-elementor' ); ?></button>
			</div>

			<span class="kodely-widgets-manager__count">
				<strong id="kodely-widgets-enabled-count"><?php echo esc_html( (string) $kodely_counts['enabled'] ); ?></strong>
				<?php
				printf(
					/* translators: %s: total number of widgets. */
					esc_html__( 'of %s widgets enabled', 'kodely-widgets-for-elementor' ),
					'<strong>' . esc_html( (string) $kodely_counts['total'] ) . '</strong>'
				);
				?>
			</span>
		</div>

		<?php foreach ( $kodely_groups as $kodely_group_key => $kodely_group ) : ?>
			<?php
			$kodely_group_widgets = $manager->get_group_widgets( $kodely_group_key );
			if ( empty( $kodely_group_widgets ) ) {
				continue;
			}
			?>
			<div class="kodely-widgets-group" data-group="<?php echo esc_attr( $kodely_group_key ); ?>">
				<div class="kodely-widgets-group__head">
					<div>
						<h2 class="kodely-widgets-group__title"><?php echo esc_html( $kodely_group['label'] ); ?></h2>
						<?php if ( ! empty( $kodely_group['description'] ) ) : ?>
							<p class="kodely-widgets-group__desc"><?php echo esc_html( $kodely_group['description'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="kodely-widgets-group__actions">
						<button type="button" class="button button-small" data-kodely-group-bulk="enable"><?php esc_html_e( 'Enable All', 'kodely-widgets-for-elementor' ); ?></button>
						<button type="button" class="button button-small" data-kodely-group-bulk="disable"><?php esc_html_e( 'Disable All', 'kodely-widgets-for-elementor' ); ?></button>
					</div>
				</div>

				<ul class="kodely-widgets-list">
					<?php foreach ( $kodely_group_widgets as $kodely_slug => $kodely_widget ) : ?>
						<?php
						$field_id     = 'kodely-widget-' . $kodely_group_key . '-' . $kodely_slug;
						$label        = isset( $kodely_widget['label'] ) ? $kodely_widget['label'] : ucwords( str_replace( '-', ' ', $kodely_slug ) );
						$enabled      = $manager->is_enabled( $kodely_group_key, $kodely_slug );
						$recommended  = $manager->is_recommended( $kodely_group_key, $kodely_slug );
						?>
						<li class="kodely-widgets-item" data-search="<?php echo esc_attr( strtolower( $label . ' ' . $kodely_slug ) ); ?>" data-recommended="<?php echo $recommended ? '1' : '0'; ?>">
							<label class="kodely-widgets-item__label" for="<?php echo esc_attr( $field_id ); ?>">
								<input
									type="checkbox"
									class="kodely-widgets-item__input"
									id="<?php echo esc_attr( $field_id ); ?>"
									name="kodely_widgets[<?php echo esc_attr( $kodely_group_key ); ?>][<?php echo esc_attr( $kodely_slug ); ?>]"
									value="1"
									<?php checked( $enabled ); ?>
								/>
								<span class="kodely-widgets-item__switch" aria-hidden="true"></span>
								<span class="kodely-widgets-item__text">
									<span class="kodely-widgets-item__title">
										<?php echo esc_html( $label ); ?>
										<?php if ( ! $recommended ) : ?>
											<span class="kodely-widgets-item__badge" title="<?php esc_attr_e( 'Starts switched off on new sites.', 'kodely-widgets-for-elementor' ); ?>"><?php esc_html_e( 'rarely used', 'kodely-widgets-for-elementor' ); ?></span>
										<?php endif; ?>
									</span>
									<span class="kodely-widgets-item__slug"><?php echo esc_html( $kodely_slug ); ?></span>
								</span>
							</label>
						</li>
					<?php endforeach; ?>
				</ul>

				<p class="kodely-widgets-group__empty" hidden><?php esc_html_e( 'No widgets match your search.', 'kodely-widgets-for-elementor' ); ?></p>
			</div>
		<?php endforeach; ?>

		<p class="kodely-widgets-manager__submit">
			<?php submit_button( esc_html__( 'Save Changes', 'kodely-widgets-for-elementor' ), 'primary large', 'submit', false ); ?>
		</p>
	</form>
</div>
<?php
};
