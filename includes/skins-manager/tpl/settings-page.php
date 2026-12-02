<?php
/**
 * Visual skins manager screen.
 *
 * @var Kodely_Widgets_Skins_Manager $manager
 * @package Kodely_Widgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

return static function ( array $kodely_widgets_for_elementor_template_args ) {
	if ( $kodely_widgets_for_elementor_template_args ) {
		extract( $kodely_widgets_for_elementor_template_args, EXTR_SKIP );
	}
$kodely_registry = $manager->get_registry();
$kodely_counts   = $manager->get_counts();
?>
<div class="wrap kodely-skins-manager">

	<h1 class="wp-heading-inline"><?php esc_html_e( 'Skins Manager', 'kodely-widgets-for-elementor' ); ?></h1>

	<?php if ( ! empty( $_GET['kodely-skins-updated'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Skin settings saved. The Elementor cache has been cleared.', 'kodely-widgets-for-elementor' ); ?></p>
		</div>
	<?php endif; ?>

	<p class="kodely-skins-manager__intro">
		<?php esc_html_e( 'Choose which design skins appear in Elementor. Disable unused skins to keep the editor lighter. Click a card to select or deselect it.', 'kodely-widgets-for-elementor' ); ?>
	</p>

	<div class="notice notice-warning inline kodely-skins-manager__warning">
		<p>
			<strong><?php esc_html_e( 'Important:', 'kodely-widgets-for-elementor' ); ?></strong>
			<?php esc_html_e( 'If a skin is already used on a page and you disable it, Elementor will fall back to the default layout for that widget until you enable the skin again.', 'kodely-widgets-for-elementor' ); ?>
		</p>
	</div>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="kodely-skins-manager-form">
		<input type="hidden" name="action" value="<?php echo esc_attr( Kodely_Widgets_Skins_Manager::NONCE_ACTION ); ?>" />
		<?php wp_nonce_field( Kodely_Widgets_Skins_Manager::NONCE_ACTION ); ?>

		<div class="kodely-skins-manager__toolbar">
			<input type="search" id="kodely-skins-search" class="kodely-skins-manager__search" placeholder="<?php esc_attr_e( 'Search skins or widgets…', 'kodely-widgets-for-elementor' ); ?>" />

			<div class="kodely-skins-manager__bulk">
				<button type="button" class="button" data-kodely-bulk="recommended"><?php esc_html_e( 'Use Recommended', 'kodely-widgets-for-elementor' ); ?></button>
				<button type="button" class="button" data-kodely-bulk="enable"><?php esc_html_e( 'Enable All', 'kodely-widgets-for-elementor' ); ?></button>
				<button type="button" class="button" data-kodely-bulk="disable"><?php esc_html_e( 'Disable All', 'kodely-widgets-for-elementor' ); ?></button>
			</div>

			<span class="kodely-skins-manager__count">
				<strong id="kodely-skins-enabled-count"><?php echo esc_html( (string) $kodely_counts['enabled'] ); ?></strong>
				<?php
				printf(
					/* translators: %s: total number of skins. */
					esc_html__( 'of %s skins enabled', 'kodely-widgets-for-elementor' ),
					'<strong>' . esc_html( (string) $kodely_counts['total'] ) . '</strong>'
				);
				?>
			</span>
		</div>

		<?php foreach ( $kodely_registry as $kodely_widget_slug => $kodely_widget ) : ?>
			<?php
			$kodely_skins = $manager->get_widget_skins( $kodely_widget_slug );
			if ( empty( $kodely_skins ) ) {
				continue;
			}
			$widget_label = isset( $kodely_widget['label'] ) ? $kodely_widget['label'] : $kodely_widget_slug;
			?>
			<div class="kodely-skins-group" data-group="<?php echo esc_attr( $kodely_widget_slug ); ?>">
				<div class="kodely-skins-group__head">
					<div>
						<h2 class="kodely-skins-group__title"><?php echo esc_html( $widget_label ); ?></h2>
						<p class="kodely-skins-group__desc"><?php echo esc_html( $kodely_widget_slug ); ?></p>
					</div>
					<div class="kodely-skins-group__actions">
						<button type="button" class="button button-small" data-kodely-group-bulk="enable"><?php esc_html_e( 'Enable All', 'kodely-widgets-for-elementor' ); ?></button>
						<button type="button" class="button button-small" data-kodely-group-bulk="disable"><?php esc_html_e( 'Disable All', 'kodely-widgets-for-elementor' ); ?></button>
					</div>
				</div>

				<ul class="kodely-skins-grid">
					<?php foreach ( $kodely_skins as $kodely_skin_id => $kodely_skin ) : ?>
						<?php
						$field_id    = 'kodely-skin-' . $kodely_widget_slug . '-' . $kodely_skin_id;
						$label       = isset( $kodely_skin['label'] ) ? $kodely_skin['label'] : $kodely_skin_id;
						$enabled     = $manager->is_enabled( $kodely_widget_slug, $kodely_skin_id );
						$recommended = $manager->is_recommended( $kodely_widget_slug, $kodely_skin_id );
						$preview     = $manager->get_preview_url( $kodely_widget_slug, array_merge( $kodely_skin, array( 'id' => $kodely_skin_id ) ) );
						$search      = strtolower( $widget_label . ' ' . $label . ' ' . $kodely_widget_slug . ' ' . $kodely_skin_id );
						?>
						<li
							class="kodely-skins-card<?php echo $enabled ? ' is-enabled' : ''; ?>"
							data-search="<?php echo esc_attr( $search ); ?>"
							data-recommended="<?php echo $recommended ? '1' : '0'; ?>"
						>
							<label class="kodely-skins-card__label" for="<?php echo esc_attr( $field_id ); ?>">
								<span class="kodely-skins-card__preview">
									<?php if ( $preview ) : ?>
										<img src="<?php echo esc_url( $preview ); ?>" alt="" loading="lazy" width="480" height="300" />
									<?php else : ?>
										<span class="kodely-skins-card__placeholder"><?php echo esc_html( $label ); ?></span>
									<?php endif; ?>
									<span class="kodely-skins-card__check" aria-hidden="true"></span>
								</span>
								<span class="kodely-skins-card__meta">
									<span class="kodely-skins-card__title">
										<?php echo esc_html( $label ); ?>
										<?php if ( ! $recommended ) : ?>
											<span class="kodely-skins-card__badge"><?php esc_html_e( 'extra', 'kodely-widgets-for-elementor' ); ?></span>
										<?php endif; ?>
									</span>
									<span class="kodely-skins-card__slug"><?php echo esc_html( $kodely_skin_id ); ?></span>
								</span>
								<input
									type="checkbox"
									class="kodely-skins-card__input"
									id="<?php echo esc_attr( $field_id ); ?>"
									name="kodely_skins[<?php echo esc_attr( $kodely_widget_slug ); ?>][<?php echo esc_attr( $kodely_skin_id ); ?>]"
									value="1"
									<?php checked( $enabled ); ?>
								/>
							</label>
						</li>
					<?php endforeach; ?>
				</ul>

				<p class="kodely-skins-group__empty" hidden><?php esc_html_e( 'No skins match your search.', 'kodely-widgets-for-elementor' ); ?></p>
			</div>
		<?php endforeach; ?>

		<p class="kodely-skins-manager__submit">
			<?php submit_button( esc_html__( 'Save Changes', 'kodely-widgets-for-elementor' ), 'primary large', 'submit', false ); ?>
		</p>
	</form>
</div>
<?php
};
