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
			<?php // Same page lookup as pageManager.js, run before the first paint, at the start of the content so that no section is painted before it: the other sections and the sidebar stay hidden without a flash (pageManager.js removes the style). ?>
			<script>
				( function () {
					try {
						var page = window.location.hash.slice( 1 ).split( '=' )[0] || window.localStorage.getItem( 'lb-hash' ) || 'dashboard';

						var content = document.querySelector( '.lb-Content' );

						content.dataset.page = page;

						// pageManager.js adds it on every page: adding it now avoids a width change (layout shift) of the
						// content and sidebar when the script runs, and applies the Dashboard container styles at first paint.
						content.classList.add( 'isNotFull' );

						if ( /^[\w-]+$/.test( page ) ) {
							var style = document.createElement( 'style' );
							style.id = 'lb-first-paint';
							style.textContent = '.lb-Content .lb-Page:not(#' + page + '){display:none}';
							style.setAttribute( 'data-page', page );
							document.head.appendChild( style );
						}
					} catch ( e ) {}
				}() );
			</script>
			<form action="options.php" method="POST" id="<?php echo esc_attr( $data['slug'] ); ?>_options">
				<?php settings_fields( $data['slug'] ); ?>
				<?php $this->render_form_sections(); ?>
				<?php $this->render_hidden_fields(); ?>
				<input type="submit" class="lb-button" id="lb-options-submit" value="<?php echo esc_attr( $data['btn_submit_text'] ); ?>">
			</form>
			<?php
			$this->render_tools_section( $data['tools_page'] );
			?>
			<script>
				// An unknown page must not blank the screen: drop the first paint style when the section does not exist.
				( function () {
					var style = document.getElementById( 'lb-first-paint' );
					var section = style ? document.getElementById( style.getAttribute( 'data-page' ) ) : null;

					if ( style && ( ! section || ! section.classList.contains( 'lb-Page' ) ) ) {
						style.remove();
					}
				}() );
			</script>
		</section>

		<?php
		$lionboost_sidebar = trim( (string) $this->generate( 'partials/sidebar' ) );

		if ( '' !== $lionboost_sidebar ) :
			?>
		<aside class="lb-Sidebar">
			<?php echo $lionboost_sidebar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Dynamic content is properly escaped in the view. ?>
		</aside>
		<?php endif; ?>
	</div>

	<div class="lb-Popin-overlay"></div>
	<?php
	/**
	 * Fires after the Settings page content
	 *
	 * @since 3.5
	 * @author Remy Perona
	 */
	do_action( 'lionboost_settings_page_footer' );
	?>
</div>
