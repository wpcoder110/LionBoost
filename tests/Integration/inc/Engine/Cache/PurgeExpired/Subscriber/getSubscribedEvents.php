<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\PurgeExpired\Subscriber;

use WPMedia\PHPUnit\Integration\TestCase;
use LionBoost\Engine\Cache\PurgeExpired\Subscriber;

/**
 * Test class covering Subscriber::get_subscribed_events
 * @group Subscriber
 */
class TestGetSubscribedEvents extends TestCase {

	public function testShouldReturnSubscribedEventsArray() {
		$events = [
			'init'                    => 'schedule_event',
			'lionboost_deactivation'     => 'unschedule_event',
			'lionboost_purge_time_event' => 'purge_expired_files',
			'cron_schedules'          => 'custom_cron_schedule',
		];

		$this->assertSame(
			$events,
			Subscriber::get_subscribed_events()
		);
	}
}
