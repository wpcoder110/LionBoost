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
		if ( $count ) {
			return (int) $wpdb->get_var( $wpdb->prepare(
				"SELECT COUNT(*) FROM $wpdb->options WHERE (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d",
				$regular, $network, time() - 1
			) );
		}
		return $wpdb->get_col( $wpdb->prepare(
			"SELECT option_name FROM $wpdb->options WHERE (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d",
			$regular, $network, time() - 1
		) );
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
		return $removed;
	}
}
