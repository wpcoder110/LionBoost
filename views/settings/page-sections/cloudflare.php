<?php
/**
 * Cloudflare section template.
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
		<h2 class="lb-title1">
			<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . 'logo-cloudflare.svg' ); ?>" width="246" height="35" alt="Logo Cloudflare">
		</h2>
	</div>
	<?php $this->render_settings_sections( $data['id'] ); ?>
	<div class="lb-optionHeader">
		<h3 class="lb-title2"><?php esc_html_e( 'Cloudflare Cache', 'lionboost' ); ?></h3>
	</div>
	<?php if ( current_user_can( 'lionboost_purge_cloudflare_cache' ) ) : ?>
	<div class="lb-fieldsContainer">
		<div class="lb-fieldsContainer-description">
			<?php
			printf(
				// translators: %s is a "Learn more" link.
				esc_html__( 'Purges cached resources for your website. %s', 'lionboost' ),
				'<a href="' . esc_url( __( 'https://support.cloudflare.com/hc/en-us/articles/200169246', 'lionboost' ) ) . '" target="_blank">' . esc_html__( 'Learn more', 'lionboost' ) . '</a>'
			);
			?>
		</div><br>
		<?php
		$this->render_action_button(
			'link',
			'lionboost_purge_cloudflare',
			[
				'label'      => __( 'Clear all Cloudflare cache files', 'lionboost' ),
				'attributes' => [
					'class' => 'lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-trash',
				],
			]
		);
		?>
	</div>
	<?php endif; ?>
</div>
