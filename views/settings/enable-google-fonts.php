<?php
/**
 * Enable Google Fonts template.
 *
 * @since 3.7
 */

defined( 'ABSPATH' ) || exit;

?>
<div id="lb-mobile_cpcss_view" class="lb-tools">
	<div class="lb-tools-col">
		<div class="lb-title3 lb-tools-label lb-icon-stack"><?php esc_html_e( 'Enable Google Font Optimization', 'lionboost' ); ?></div>
		<div class="lb-field-description lb-hide-on-click"><?php esc_html_e( 'Improves font performance and combines multiple font requests to reduce the number of HTTP requests.', 'lionboost' ); ?></div>
		<div class="lb-field-description lb-hide-on-click">
			<?php
			printf(
				// translators: %1$s = opening link tag, %2$s = closing link tag.
				esc_html__( 'This is a one-time action and this button will be removed afterwards. %1$sMore info%2$s', 'lionboost' ),
				'<a href="' . esc_url( $data['beacon']['url'] ) . '" target="_blank" rel="noopener noreferrer">',
				'</a>'
				);
			?>
		</div>
		<div class="lb-field-description lb-field lb-isHidden lb-show-on-click">
			<?php
			printf(
				// translators: %1$s = opening link tag, %2$s = closing link tag.
				esc_html__( 'Google Fonts Optimization is now enabled for your site. %1$sMore info%2$s', 'lionboost' ),
				'<a href="' . esc_url( $data['beacon']['url'] ) . '" target="_blank" rel="noopener noreferrer">',
				'</a>'
				);
			?>
		</div>
	</div>
	<div class="lb-tools-col">
		<button id="lb-action-lionboost_enable_google_fonts" class="lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-refresh">
			<?php esc_html_e( 'Optimize Google Fonts', 'lionboost' ); ?>
		</button>
	</div>
</div>
