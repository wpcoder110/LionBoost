<?php

defined( 'ABSPATH' ) || exit;

/**
 * Indicate to bypass lionboost optimizations.
 *
 * Checks for "nolionboost" query string in the url to bypass lionboost processes.
 *
 * @since 3.7
 *
 * @return bool True to indicate should bypass; false otherwise.
 */
function lionboost_bypass() {
	static $bypass = null;

	if ( lionboost_get_constant( 'LIONBOOST_IS_TESTING', false ) ) {
		$bypass = null;
	}

	if ( ! is_null( $bypass ) ) {
		return $bypass;
	}

	$bypass = isset( $_GET['nolionboost'] ) && 0 !== $_GET['nolionboost']; // phpcs:ignore WordPress.Security.NonceVerification

	return $bypass;
}
