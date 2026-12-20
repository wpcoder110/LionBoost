<?php
namespace LionBoost\Engine\Admin\Database;

/**
 * Handles the database optimization process.
 */
class Optimization {
	/**
	 * Background process instance
	 *
	 * @var OptimizationProcess $process Background Process instance.
	 */
	protected $process;

	/**
	 * Class constructor.
	 *
	 * @param OptimizationProcess $process Background process instance.
	 */
	public function __construct( OptimizationProcess $process ) {
		$this->process = $process;
	}

	/**
	 * Get Database options
	 *
	 * @since 3.0.4
	 *
	 * @return array
	 */
	public function get_options() {
		return [
			'database_revisions'        => __( 'Revisions', 'lionboost' ),
			'database_auto_drafts'      => __( 'Auto Drafts', 'lionboost' ),
			'database_trashed_posts'    => __( 'Trashed Posts', 'lionboost' ),
			'database_spam_comments'    => __( 'Spam Comments', 'lionboost' ),
			'database_trashed_comments' => __( 'Trashed Comments', 'lionboost' ),
			'database_all_transients'   => __( 'Expired transients', 'lionboost' ),
			'database_optimize_tables'  => __( 'Tables', 'lionboost' ),
		];
	}

	/**
	 * Performs the database optimization
	 *
	 * @since 2.11
	 *
	 * @param array $options LionBoost Database options.
	 */
	public function process_handler( $options ) {
		if ( method_exists( $this->process, 'cancel_process' ) ) { // @phpstan-ignore-line
			$this->process->cancel_process();
		}

		array_map( [ $this->process, 'push_to_queue' ], $options );

		$this->process->save()->dispatch();
	}

	/**
	 * Count the number of items concerned by the database cleanup
	 *
	 * @since 2.8
	 *
	 * @param string $type Item type to count.
	 * @return int Number of items for this type
	 */
	public function count_cleanup_items( $type ) {
		if ( 'database_all_transients' === $type ) {
			return ExpiredTransients::count();
		}
		if ( 'database_optimize_tables' === $type ) {
			return count( CleanupTargets::tables() );
		}
		return (int) CleanupTargets::find( $type, true );
	}
}
