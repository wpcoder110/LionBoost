<?php
declare(strict_types=1);

namespace LionBoost\Engine\HealthCheck;

use ActionScheduler_Versions;
use ActionScheduler;
use ActionScheduler_StoreSchema;
use ActionScheduler_LoggerSchema;
use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\Engine\Activation\ActivationInterface;

class ActionSchedulerCheck implements Subscriber_Interface, ActivationInterface {
	/**
	 * Array of events this subscriber listens to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		$slug = lionboost_get_constant( 'LIONBOOST_SLUG', 'lionboost_settings' );

		return [
			'update_option_' . $slug => [ 'check_on_update_options', 10, 2 ],
			'lionboost_update'       => 'maybe_recreate_as_tables',
		];
	}

	/**
	 * Actions to perform on plugin activation
	 *
	 * @return void
	 */
	public function activate() {
		// @phpstan-ignore-next-line
		add_action( 'lionboost_activation', [ $this, 'maybe_recreate_as_tables' ] );
	}

	/**
	 * Maybe recreate Action Scheduler tables if they are missing
	 *
	 * @return bool
	 */
	public function maybe_recreate_as_tables(): bool {
		if ( ! $this->is_valid_action_scheduler_version() ) {
			return false;
		}

		if ( $this->is_valid_as_tables() ) {
			return false;
		}

		$store_schema  = new ActionScheduler_StoreSchema();
		$logger_schema = new ActionScheduler_LoggerSchema();
		$store_schema->register_tables( true );
		$logger_schema->register_tables( true );

		return true;
	}

	/**
	 * Maybe recreate the Action Scheduler tables when preload is turned on
	 *
	 * @param mixed $old_value The old option value.
	 * @param mixed $value The new option value.
	 *
	 * @return bool
	 */
	public function check_on_update_options( $old_value, $value ): bool {
		if ( ! isset( $old_value['manual_preload'], $value['manual_preload'] ) ) {
			return false;
		}

		if ( (int) $old_value['manual_preload'] === (int) $value['manual_preload'] ) {
			return false;
		}

		if ( 1 !== (int) $value['manual_preload'] ) {
			return false;
		}

		return $this->maybe_recreate_as_tables();
	}

	/**
	 * Check if Action Scheduler tables exists
	 *
	 * @return bool
	 */
	private function is_valid_as_tables(): bool {
		$cached_count = get_transient( 'lionboost_as_tables_count' );

		if (
			false !== $cached_count
			&&
			! is_admin()
		) { // Stop caching in admin UI.
			return 4 === (int) $cached_count;
		}

		$store  = new ActionScheduler_StoreSchema();
		$logger = new ActionScheduler_LoggerSchema();
		// Older copies loaded by another plugin may only support schema registration.
		if ( ! is_callable( [ $store, 'tables_exist' ] ) || ! is_callable( [ $logger, 'tables_exist' ] ) ) {
			$store->register_tables();
			$logger->register_tables();
			return true;
		}

		$valid = $store->tables_exist() && $logger->tables_exist();
		set_transient( 'lionboost_as_tables_count', $valid ? 4 : 0, lionboost_get_constant( 'DAY_IN_SECONDS', 86400 ) );
		return $valid;
	}

	/**
	 * Validate if the currenlt loaded action scheduler's version is more than 3.0.0.
	 * Note: Latest_version method in ActionScheduler_Versions class will return false with first activation
	 * in case we don't have any other active plugin which loads Action Scheduler.
	 * Because with activation, our Action Scheduler still not initialized yet.
	 *
	 * @return bool
	 */
	private function is_valid_action_scheduler_version() {
		if ( ! class_exists( 'ActionScheduler_Versions' ) || ! class_exists( 'ActionScheduler' ) ) {
			return false;
		}

		$version = ActionScheduler_Versions::instance()->latest_version();
		return ! $version || version_compare( $version, '3.0.0', '>=' );
	}
}
