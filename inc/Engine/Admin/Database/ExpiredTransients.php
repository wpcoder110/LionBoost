<?php
namespace LionBoost\Engine\Admin\Database;

defined( 'ABSPATH' ) || exit;

/** Expire database entries only on their owning site. */
final class ExpiredTransients {
	private static function find( bool $count ) {
		global $wpdb;
		if ( wp_using_ext_object_cache() ) {
			return $count ? 0 : [];
		}
		$regular = $wpdb->esc_like( '_transient_timeout_' ) . '%';
		$network = is_multisite() ? $regular : $wpdb->esc_like( '_site_transient_timeout_' ) . '%';
		// Core has no API to enumerate expired timeout keys. Cache only the preview count.
		// A cleanup must inspect fresh keys and let the Transients API recheck expiry.
		if ( $count ) {
			$cached = wp_cache_get( 'expired_count', 'lionboost' );
			if ( false !== $cached ) {
				return (int) $cached;
			}
			$total = (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(*) FROM $wpdb->options WHERE (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d",
					$regular, $network, time() - 1
				)
			);
			wp_cache_set( 'expired_count', $total, 'lionboost', MINUTE_IN_SECONDS );
			return $total;
		}
		return $wpdb->get_col(
			$wpdb->prepare(
				"SELECT option_name FROM $wpdb->options WHERE (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d",
				$regular, $network, time() - 1
			)
		);
	}

	public static function count(): int {
		return self::find( true );
	}

	public static function clean(): int {
		$removed = 0;
		foreach ( self::find( false ) as $timeout ) {
			if ( 0 === strpos( $timeout, '_site_transient_timeout_' ) ) {
				get_site_transient( substr( $timeout, strlen( '_site_transient_timeout_' ) ) );
			} elseif ( 0 === strpos( $timeout, '_transient_timeout_' ) ) {
				get_transient( substr( $timeout, strlen( '_transient_timeout_' ) ) );
			} else {
				continue;
			}
			if ( false === get_option( $timeout ) ) {
				++$removed;
			}
		}
		wp_cache_delete( 'expired_count', 'lionboost' );
		return $removed;
	}
}
