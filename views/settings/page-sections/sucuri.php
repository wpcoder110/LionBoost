<?php
/**
 * Sucuri Cache section template.
 *
 * @since  3.2
 * @author Grégory Viguier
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
		<h2 class="lb-title1">
			<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . 'logo-sucuri.png' ); ?>" width="99" height="35" alt="<?php echo esc_attr( $data['title'] ); ?>">
		</h2>
	</div>
	<?php $this->render_settings_sections( $data['id'] ); ?>
	<?php if ( current_user_can( 'lionboost_purge_sucuri_cache' ) ) : ?>
	<div class="lb-optionHeader">
		<h3 class="lb-title2"><?php echo esc_html( $data['title'] ); ?></h3>
	</div>
	<div class="lb-fieldsContainer">
		<div class="lb-fieldsContainer-description">
			<?php
			printf(
				// translators: %s is a "Learn more" link.
				esc_html__( 'Purges cached resources for your website. %s', 'lionboost' ),
				'<a href="https://kb.sucuri.net/firewall/Performance/clearing-cache" target="_blank">' . esc_html__( 'Learn more', 'lionboost' ) . '</a>'
			);
			?>
		</div><br>
		<?php
			$this->render_action_button(
				'link',
				'lionboost_purge_sucuri',
				[
					'label'      => __( 'Clear all Sucuri cache files', 'lionboost' ),
					'attributes' => [
						'class' => 'lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-trash',
					],
				]
			);
		?>
	</div>
	<?php endif; ?>
</div>
