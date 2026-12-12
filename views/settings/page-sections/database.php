<?php
/**
 * Database section template.
 *
 * @since 3.0
 *
 * @param array {
 *     Section arguments.
 *
 *     @type string $id    Page section identifier.
 *     @type string $title Page section title.
 * }
 */

defined( 'ABSPATH' ) || exit;

?>

<div id="<?php echo esc_attr( $data['id'] ); ?>" class="lb-Page">
	<div class="lb-sectionHeader">
		<h2 class="lb-title1 lb-icon-database"><?php echo esc_html( $data['title'] ); ?></h2>
	</div>
	<?php $this->render_settings_sections( $data['id'] ); ?>
	<div class="lb-fieldsContainer-helper lb-icon-important">
		<?php esc_html_e( 'Backup your database before you run a cleanup!', 'lionboost' ); ?>
		<p><?php esc_html_e( 'Once a database optimization has been performed, there is no way to undo it.', 'lionboost' ); ?></p>
	</div>
	<input type="submit" class="lb-button" name="lionboost_settings[submit_optimize]" value="<?php esc_attr_e( 'Save Changes and Optimize', 'lionboost' ); ?>">
</div>
