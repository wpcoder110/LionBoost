<?php
/**
 * Import form template.
 *
 * @since 3.0
 *
 * @param array $data {
 *     Import form data.
 *
 *     @type array  $upload_dir  Array containing data about the upload dir, and an error key and message if needed.
 *     @type string $size        Max upload size in a human readable format.
 *     @type string $bytes       Raw max upload size.
 *     @type string $action      WordPress action associated with the form.
 *     @type string $submit_text Content for the submit button.
 * }
 */

defined( 'ABSPATH' ) || exit;

if ( ! empty( $data['upload_dir']['error'] ) ) {
	?>
	<div class="error"><p><?php esc_html_e( 'Before you can upload your import file, you will need to fix the following error:', 'lionboost' ); ?></p>
	<p><strong><?php echo esc_html( $data['upload_dir']['error'] ); ?></strong></p></div>
	<?php
} else {
	?>
	<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="POST" enctype="multipart/form-data" class="lb-tools">
		<div class="lb-tools-col">
			<label for="upload" class="lb-title3 lb-tools-label lb-icon-import"><?php esc_html_e( 'Import settings', 'lionboost' ); ?></label>
			<div class="lb-upload">
				<input type="file" accept=".txt,.json" id="upload" name="import" size="25" />
				<small for="upload" class="lb-field-description">
					<?php
					// translators: %s is the maximum upload size set on the current server.
					printf( esc_html__( 'Choose a file from your computer (maximum size: %s)', 'lionboost' ), esc_html( $data['size'] ) );
					?>
				</small>
			</div>
			<input type="hidden" name="max_file_size" value="<?php echo esc_attr( $data['bytes'] ); ?>" />
			<input type="hidden" name="action" value="<?php echo esc_attr( $data['action'] ); ?>" />
		</div>
		<div class="lb-tools-col">
			<?php
			wp_nonce_field( $data['action'], $data['action'] . '_nonce' );
			?>
			<button type="submit" class="lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-chevron-up" value="<?php echo esc_attr( $data['submit_text'] ); ?>"><?php echo esc_attr( $data['submit_text'] ); ?></button>
		</div>
	</form>
	<?php
}
