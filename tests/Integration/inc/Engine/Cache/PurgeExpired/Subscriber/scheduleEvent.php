<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\PurgeExpired\Subscriber;

use WPMedia\PHPUnit\Integration\TestCase;
use LionBoost\Admin\Options_Data;
use LionBoost\Admin\Options;
use LionBoost\Engine\Cache\PurgeExpired\PurgeExpiredCache;
use LionBoost\Engine\Cache\PurgeExpired\Subscriber;

/**
 * Test class covering Subscriber::schedule_event
 *
 * @uses \LionBoost\Admin\Options
 * @uses \LionBoost\Admin\Options_Data
 * @group Subscriber
 */
class Test_ScheduleEvent extends TestCase {

	private function getSubscriberInstance() {
		return new Subscriber(
			new Options_Data( ( new Options( 'lionboost_' ) )->get( 'settings' ) ),
			new PurgeExpiredCache( lionboost_get_constant( 'LIONBOOST_CACHE_PATH' ) )
		);
	}

	public function testShouldScheduleEvent() {
		update_option(
			'lionboost_settings',
			[
				'purge_cron_interval' => 10,
				'purge_cron_unit'     => HOUR_IN_SECONDS,
			]
		);

		$this->getSubscriberInstance()->schedule_event();

		$this->assertNotFalse( wp_next_scheduled( 'lionboost_purge_time_event' ) );

		wp_clear_scheduled_hook( 'lionboost_purge_time_event' );
	}

	public function testShouldNotScheduleEventWhenNoLifespan() {
		update_option(
			'lionboost_settings',
			[
				'purge_cron_interval' => 0,
				'purge_cron_unit'     => HOUR_IN_SECONDS,
			]
		);

		$this->getSubscriberInstance()->schedule_event();

		$this->assertFalse( wp_next_scheduled( 'lionboost_purge_time_event' ) );
	}
}
