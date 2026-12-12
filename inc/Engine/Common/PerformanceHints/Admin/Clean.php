<?php
declare(strict_types=1);

namespace LionBoost\Engine\Common\PerformanceHints\Admin;

use LionBoost\Engine\Admin\Settings\DataClearingTrait;

class Clean {
	use DataClearingTrait;

	/**
	 * Truncate performance hints tables when clicking on the dashboard button
	 *
	 * @return void
	 */
	public function clean_performance_hints(): void {
		if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'lionboost_clean_performance_hints' ) ) {
			wp_nonce_ays( '' );
		}

		if ( ! current_user_can( 'lionboost_manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'lionboost' ), '', [ 'response' => 403 ] );
		}

		/**
		 * Filters the value of the Performance hints clean
		 *
		 * @since 3.17
		 *
		 * @param array $clean An array containing the status and message.
		 */
		$clean = wpm_apply_filters_typed( 'array', 'lionboost_performance_hints_clean_all', [] );

		$this->clean_data( $clean, 'lionboost_performance_hints_clear_message' );
	}

	/**
	 * Clean performance hints data for current url.
	 *
	 * @return void
	 */
	public function clean_url_performance_hints(): void {
		if ( ! current_user_can( 'lionboost_manage_options' ) ) {
			return;
		}

		check_admin_referer( 'lionboost_clean_performance_hints_url' );

		/**
		 * Fires when cleaning a single URL for the performance hints data
		 *
		 * @since 3.17
		 */
		do_action( 'lionboost_performance_hints_clean_url' );

		wp_safe_redirect( esc_url_raw( wp_get_referer() ) );
		lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ? wp_die() : exit;
	}
}
