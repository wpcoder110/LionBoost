<?php
/**
 * Import page section template.
 *
 * @since 3.0
 *
 * @param array $data Unused.
 */

defined( 'ABSPATH' ) || exit;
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


</div>
