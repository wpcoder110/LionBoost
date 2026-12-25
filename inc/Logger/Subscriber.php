<?php
declare(strict_types=1);

namespace LionBoost\Logger;

use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\Logger\Logger;

class Subscriber implements Subscriber_Interface {
	/**
	 * Events this subscriber listens to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [
			'lionboost_deactivation' => 'clear_diagnostics',
		];
	}

	/** Keep diagnostics only while the plugin is active. */
	public function clear_diagnostics(): void {
		Logger::disable_debug();
	}
}
