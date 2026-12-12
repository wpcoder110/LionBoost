<?php
/**
 * Compatibility with Premium SEO Pack
 *
 * @link http://premiumseopack.com
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'psp' ) ) {

	/**
	 * Dequeue the stylesheet of Premium SEO Pack on LionBoost settings page.
	 *
	 * @since 2.11.6
	 * @author Arun Basil Lal
	 */
	function lionboost_dequeue_premium_seo_pack_stylesheet() {

		// Return on all pages but LionBoost settings page.
		$screen = get_current_screen();
		if ( 'settings_page_lionboost' !== $screen->id ) {
			return;
		}

		// Dequeueing this stylesheet unfreezes LionBoost.
		wp_dequeue_style( 'psp-main-style' );
	}
	add_action( 'admin_print_styles', 'lionboost_dequeue_premium_seo_pack_stylesheet', 11 );
}
