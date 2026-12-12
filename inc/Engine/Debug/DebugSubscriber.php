<?php

namespace LionBoost\Engine\Debug;

use LionBoost\Event_Management\Subscriber_Interface;

class DebugSubscriber implements Subscriber_Interface {

	/**
	 * Returns an array of events this listens to
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		return [
			'lionboost_first_install' => 'on_first_install',
		];
	}

	/**
	 * Adds the debug option on first install.
	 *
	 * @return void
	 */
	public function on_first_install(): void {
		$this->add_debug_options();
	}

	/**
	 * Adds the debug option.
	 *
	 * @return boolean
	 */
	private function add_debug_options(): bool {
		return add_option(
			'lionboost_debug',
			[
				'last_rucss_job_added' => '',
			]
		);
	}
}
