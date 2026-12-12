<?php
/**
 * CDN section template.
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
	<div class="lb-sectionHeader lb-sectionHeader--cdn">
		<h2 class="lb-title1 lb-icon-cdn"><?php echo esc_html( $data['title'] ); ?></h2>
	</div>
	<div class="lb-sectionHeader-description lb-without-padding">
		<?php esc_html_e( 'Content Delivery speeds up loading time and improves Time to First Byte (TTFB) by serving your website’s files faster.', 'lionboost' ); ?>
	</div>
	<?php
	/**
	 * Fires before displaying CDN sections on LionBoost settings page
	 *
	 * @since 3.5
	 */
	do_action( 'lionboost_before_cdn_sections' );

	$this->render_settings_sections( $data['id'] );
	/**
	 * Fires after displaying CDN sections on LionBoost settings page
	 *
	 * @since 3.5
	 */
	do_action( 'lionboost_after_cdn_sections' );
	?>
</div>
