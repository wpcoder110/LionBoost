<?php
/**
 * Settings page template.
 *
 * @since 3.0
 *
 * @param array $data {
 *      @type string $slug LionBoost slug.
 *      @type string $btn_submit_text Submit button text.
 *      @type array $tools_page Tools page data.
 * }
 */

defined( 'ABSPATH' ) || exit;

settings_errors( $data['slug'] ); ?>
<div class="lb-wrap wrap">
	<h1 class="screen-reader-text"><?php esc_html_e( 'LionBoost Settings', 'lionboost' ); ?></h1>
	<div class="lb-body">

		<header class="lb-Header">
			<div class="lb-Header-logo">
				<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . 'logo-lionboost-dark.svg' ); ?>" width="163" height="44" alt="Logo LionBoost" class="lb-Header-logo-desktop">
				<img src="<?php echo esc_url( LIONBOOST_ASSETS_IMG_URL . 'picto-lionboost-dark.svg' ); ?>" width="28" height="50" alt="Logo LionBoost" class="lb-Header-logo-mobile">
			</div>
			<div class="lb-Header-nav">
				<?php $this->render_navigation(); ?>
			</div>
			<div class="lb-Header-footer">
				<?php
				// translators: %s = Plugin version number.
				echo esc_html( sprintf( __( 'version %s', 'lionboost' ), lionboost_get_constant( 'LIONBOOST_VERSION' ) ) );
				?>
			</div>
		</header>

		<section class="lb-Content">
			<form action="options.php" method="POST" id="<?php echo esc_attr( $data['slug'] ); ?>_options">
				<?php settings_fields( $data['slug'] ); ?>
				<?php $this->render_form_sections(); ?>
				<?php $this->render_hidden_fields(); ?>
				<input type="submit" class="lb-button" id="lb-options-submit" value="<?php echo esc_attr( $data['btn_submit_text'] ); ?>">
			</form>
			<?php
			$this->render_tools_section( $data['tools_page'] );
			?>
		</section>

		<?php
		$lionboost_sidebar = trim( (string) $this->generate( 'partials/sidebar' ) );

		if ( '' !== $lionboost_sidebar ) :
			?>
		<aside class="lb-Sidebar">
			<?php echo wp_kses_post( $lionboost_sidebar ); ?>
		</aside>
		<?php endif; ?>
	</div>

	<div class="lb-Popin-overlay"></div>
	<?php
	/**
	 * Fires after the Settings page content
	 *
	 * @since 3.5
	 */
	do_action( 'lionboost_settings_page_footer' );
	?>
</div>
