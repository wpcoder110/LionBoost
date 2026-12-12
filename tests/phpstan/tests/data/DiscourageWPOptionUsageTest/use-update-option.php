<?php

namespace LionBoost\Engine\Admin;

use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\ThirdParty\ReturnTypesTrait;

class ActionSchedulerSubscriber implements Subscriber_Interface {

	use ReturnTypesTrait;

	public static function get_subscribed_events() {
		return [
			'hook' => 'callback',
		];
	}

	public function callback() {
		update_option('test_option', false );
		return true;
	}
}
