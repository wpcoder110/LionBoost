<?php
namespace LionBoost\Engine\Admin\Database;

use LionBoost_WP_Background_Process;

/**
 * Extends the background process class for the database optimization background process.
 *
 * @see LionBoost_WP_Background_Process
 */
class OptimizationProcess extends LionBoost_WP_Background_Process {
	/**
	 * Prefix
	 *
	 * @var string
	 */
	protected $prefix = 'lionboost';

	/**
	 * Specific action identifier for sitemap preload.
	 *
	 * @var string Action identifier
	 */
	protected $action = 'database_optimization';

	/**
	 * Count the number of optimized items.
	 *
	 * @var array $count An array of indexed number of optimized items.
	 */
	protected $count = [];

	/**
	 * Dispatch
	 *
	 * @return void
	 */
	public function dispatch() {
		set_transient( 'lionboost_database_optimization_process', 'running', HOUR_IN_SECONDS );

		// Perform remote post.
		parent::dispatch();
	}

	/**
	 * Perform the optimization corresponding to $item
	 *
	 * @param mixed $item Queue item to iterate over.
	 *
	 * @return bool false
	 */
	protected function task( $item ) {
		global $wpdb;

		$number = 0;
		if ( 'database_all_transients' === $item ) {
			$number = ExpiredTransients::clean();
		} elseif ( 'database_optimize_tables' === $item ) {
			foreach ( CleanupTargets::tables( true ) as $table ) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery -- Core has no table optimization API. Only freshly checked core tables reach this identifier placeholder.
				$result = $wpdb->query( $wpdb->prepare( 'OPTIMIZE TABLE %i', $table ) );
				if ( false !== $result && self::optimization_succeeded( $wpdb->last_result ) ) {
					++$number;
				}
			}
			wp_cache_delete( 'optimizable_tables', 'lionboost' );
		} elseif ( is_string( $item ) ) {
			foreach ( CleanupTargets::find( $item ) as $id ) {
				$id = (int) $id;
				if ( ! CleanupTargets::matches( $item, $id ) ) {
					continue;
				}
				switch ( $item ) {
					case 'database_revisions':
						$number += (int) ( wp_delete_post_revision( $id ) instanceof \WP_Post );
						break;
					case 'database_auto_drafts':
					case 'database_trashed_posts':
						$number += (int) ( wp_delete_post( $id, true ) instanceof \WP_Post );
						break;
					case 'database_spam_comments':
					case 'database_trashed_comments':
						$number += (int) wp_delete_comment( $id, true );
						break;
				}
			}
		}
		if ( $number ) {
			$this->count[ $item ] = $number;
		}

		return false;
	}

	/** MySQL can return a successful query with an error in the result rows. */
	private static function optimization_succeeded( array $rows ): bool {
		$ok = false;
		foreach ( $rows as $row ) {
			$type = strtolower( $row->Msg_type ?? '' );
			if ( 'error' === $type ) {
				return false;
			}
			if ( 'status' === $type ) {
				$ok = in_array( strtolower( $row->Msg_text ?? '' ), [ 'ok', 'table is already up to date' ], true );
			}
		}
		return $ok;
	}

	/**
	 * Complete
	 */
	protected function complete() {
		delete_transient( 'lionboost_database_optimization_process' );
		set_transient( 'lionboost_database_optimization_process_complete', $this->count );

		parent::complete();
	}
}
