<?php

namespace LionBoost\Engine\Admin\Settings;

trait DataClearingTrait {

	/**
	 * Truncate data table when action is taken
	 *
	 * @param array  $data An array containing the status and message.
	 * @param string $transient The transient key to set after cleaning.
	 *
	 * @return void
	 */
	protected function clean_data( $data, string $transient ): void {
		if ( ! current_user_can( 'lionboost_manage_options' ) ) {
			return;
		}

		if (
			empty( $data )
			||
			'die' === $data['status']
		) {
			wp_safe_redirect( esc_url_raw( wp_get_referer() ) );
			lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ? wp_die() : exit;
		}

		if ( 'error' === $data['status'] ) {
			wp_safe_redirect( esc_url_raw( wp_get_referer() ) );
			lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ? wp_die() : exit;
		}

		lionboost_clean_domain();

		lionboost_dismiss_box( 'lionboost_warning_plugin_modification' );

		set_transient(
			$transient,
			$data
		);

		wp_safe_redirect( esc_url_raw( wp_get_referer() ) );
		lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ? wp_die() : exit;
	}
}
