<?php
/**
 * Mobile Cache Template.
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="lb-tools">
	<div class="lb-tools-col">
		<div class="lb-title3 lb-tools-label lb-icon-export"><?php esc_html_e( 'Mobile Cache', 'lionboost' ); ?></div>
		<div class="lb-field-description" id="lb_mobile_cache_default">
			<?php
			echo esc_html__( 'Speed your site for mobile visitors.', 'lionboost' );
			?>
			<br>
			<?php
			printf(
				// translators: %1$s = opening link tag, %2$s = closing link tag.
				esc_html__( 'This is a one-time action and this button will be removed afterwards. %1$sMore info%2$s', 'lionboost' ),
				'<a href="' . esc_url( $data['url'] ) . '" target="_blank" rel="noopener noreferrer">',
				'</a>'
			);
			?>
		</div>
		<div class="lb-field-description lb-field lb-isHidden" id="lb_mobile_cache_response">
			<?php
			echo esc_html__( 'Mobile Cache is now enabled for your site.', 'lionboost' );
			?>
		</div>
	</div>
	<div class="lb-tools-col">
		<button id="lb_enable_mobile_cache" class="lb-button lb-button--icon lb-button--small lb-button--purple lb-icon-refresh">
			<?php esc_html_e( 'Enable Mobile Cache', 'lionboost' ); ?>
		</button>
	</div>
</div>
