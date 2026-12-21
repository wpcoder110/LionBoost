<?php
namespace LionBoost\Engine\Admin\Database;

defined( 'ABSPATH' ) || exit;

/** Expire only options owned by this site, preserving network entries on multisite. */
final class ExpiredTransients {
	private const BATCH_SIZE = 200;

	/** Single-site WordPress also stores site transients in the local options table. */
	private static function patterns(): array {
		global $wpdb;
		$regular = $wpdb->esc_like( '_transient_timeout_' ) . '%';
		return [
			$regular,
			is_multisite() ? $regular : $wpdb->esc_like( '_site_transient_timeout_' ) . '%',
		];
	}

	/** Preview the cleanup without loading transient values or deleting them. */
	public static function count(): int {
		global $wpdb;
		if ( wp_using_ext_object_cache() ) {
			return 0;
		}

		$cached = wp_cache_get( 'expired_count', 'lionboost' );
		if ( false !== $cached ) {
			return (int) $cached;
		}

		list( $regular, $network ) = self::patterns();
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Core does not expose a count of expired timeout keys for the current site.
		$total = $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM %i WHERE (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d",
				$wpdb->options,
				$regular,
				$network,
				time() - 1
			)
		);
		if ( null !== $total ) {
			wp_cache_set( 'expired_count', (int) $total, 'lionboost', MINUTE_IN_SECONDS );
		}
		return (int) $total;
	}

	/** Use a stable ID cursor so deleting a batch never skips the next one. */
	public static function clean(): int {
		global $wpdb;
		if ( wp_using_ext_object_cache() ) {
			return 0;
		}

		list( $regular, $network ) = self::patterns();
		$cutoff  = time() - 1;
		$cursor  = 0;
		$removed = 0;
		do {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- Core cannot page through site-local timeout keys. Each batch must read current rows as cleanup changes them.
			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT option_id, option_name FROM %i WHERE option_id > %d AND (option_name LIKE %s OR option_name LIKE %s) AND CAST(option_value AS SIGNED) BETWEEN 1 AND %d ORDER BY option_id ASC LIMIT %d",
					$wpdb->options,
					$cursor,
					$regular,
					$network,
					$cutoff,
					self::BATCH_SIZE
				)
			);
			if ( empty( $rows ) ) {
				break;
			}

			foreach ( $rows as $row ) {
				$cursor  = (int) $row->option_id;
				$timeout = $row->option_name;

				// Let WordPress recheck the expiry before removing anything.
				if ( ! is_multisite() && 0 === strpos( $timeout, '_site_transient_timeout_' ) ) {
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
		} while ( self::BATCH_SIZE === count( $rows ) );

		wp_cache_delete( 'expired_count', 'lionboost' );
		return $removed;
	}
}
