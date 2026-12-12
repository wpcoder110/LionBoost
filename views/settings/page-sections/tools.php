<?php
/**
 * Import page section template.
 *
 * @since 3.0
 *
 * @param array $data Unused.
 */

use LionBoost\Logger\Logger;

defined( 'ABSPATH' ) || exit;


// Debug mode.
$lionboost_log_description = '';

if ( lionboost_direct_filesystem()->exists( Logger::get_log_file_path() ) ) {
	$lionboost_stats = Logger::get_log_file_stats();

	if ( ! is_wp_error( $lionboost_stats ) ) {
		// translators: %1$s = formatted file size, %2$s = formatted number of entries (don't use %2$d).
		$lionboost_log_description .= sprintf( esc_html__( 'Files size: %1$s. Number of entries: %2$s.', 'lionboost' ), '<strong>' . esc_html( $lionboost_stats['bytes'] ) . '</strong>', '<strong>' . esc_html( $lionboost_stats['entries'] ) . '</strong>' );

		// translators: %1$s = opening <a> tag, %2$s = closing </a> tag.
		$lionboost_log_description .= '<br/>' . sprintf( esc_html__( '%1$sDownload the file%2$s.', 'lionboost' ), '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lionboost_download_debug_file' ), 'download_debug_file' ) ) . '">', '</a>' );

		// translators: %1$s = opening <a> tag, %2$s = closing </a> tag.
		$lionboost_log_description .= ' - ' . sprintf( esc_html__( '%1$sDelete the file%2$s.', 'lionboost' ), '<a href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=lionboost_delete_debug_file' ), 'delete_debug_file' ) ) . '">', '</a>' );
	}
}
?>

<div id="tools" class="lb-Page">
	<div class="lb-sectionHeader">
		<h2 class="lb-title1 lb-icon-tools"><?php esc_html_e( 'Tools', 'lionboost' ); ?></h2>
	</div>
	<div class="lb-tools">
		<div class="lb-tools-col">
			<div class="lb-title3 lb-tools-label lb-icon-export"><?php esc_html_e( 'Export settings', 'lionboost' ); ?></div>
			<div class="lb-field-description"><?php esc_html_e( 'Download a backup file of your settings', 'lionboost' ); ?></div>
		</div>
		<div class="lb-tools-col">
			<?php
			$this->render_action_button(
				'link',
				'lionboost_export',
				[
					'label'      => __( 'Download settings', 'lionboost' ),
					'attributes' => [
						'class' => 'lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-chevron-down',
					],
				]
			);
			?>
		</div>
	</div>

	<?php $this->render_import_form(); ?>

	<?php
	/**
	 * Fires after the Settings Tools page content
	 *
	 * @since 3.6
	 */
	do_action( 'lionboost_settings_tools_content' );
	?>

	<!-- Temporary hide the option. The logger can still be activated by adding the following to the wp-config.php file: define( 'LIONBOOST_DEBUG', true );
	<div class="lb-tools">
		<div class="lb-tools-col lb-radio">
			<div class="lb-title3 lb-tools-label">
				<input id="debug_enabled" name="lionboost_settings[debug_enabled]" value="1"<?php checked( true, Logger::debug_enabled() ); ?> type="checkbox">
				<label for="debug_enabled">
					<span data-l10n-active="On" data-l10n-inactive="Off" class="lb-radio-ui"></span>
					<?php esc_html_e( 'Debug mode', 'lionboost' ); ?>
				</label>
			</div>

			<div class="lb-field-description">
				<?php esc_html_e( 'Create a debug log file.', 'lionboost' ); ?>
			</div>
		</div>
		<div class="lb-tools-col">
			<?php echo $lionboost_log_description; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
		</div>
	</div>
	-->
</div>
