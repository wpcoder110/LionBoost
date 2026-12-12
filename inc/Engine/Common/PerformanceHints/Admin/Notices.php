<?php
declare(strict_types=1);

namespace LionBoost\Engine\Common\PerformanceHints\Admin;

use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Common\Context\ContextInterface;

class Notices {
	/**
	 * Array of factories
	 *
	 * @var array
	 */
	private $factories;

	/**
	 * Constructor
	 *
	 * @param array $factories Array of factories.
	 */
	public function __construct( array $factories ) {
		$this->factories = $factories;
	}

	/**
	 * Show admin notice after clearing performance hints tables.
	 *
	 * @return void
	 */
	public function clean_performance_hint_result() {
		if ( ! current_user_can( 'lionboost_manage_options' ) ) {
			return;
		}

		if ( empty( $this->factories ) ) {
			return;
		}

		$response = get_transient( 'lionboost_performance_hints_clear_message' );

		if ( ! $response ) {
			return;
		}

		delete_transient( 'lionboost_performance_hints_clear_message' );

		lionboost_notice_html( $response );
	}
}
