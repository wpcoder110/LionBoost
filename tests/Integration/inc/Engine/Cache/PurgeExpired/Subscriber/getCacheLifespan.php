<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\PurgeExpired\Subscriber;

use WPMedia\PHPUnit\Integration\TestCase;
use LionBoost\Admin\Options_Data;
use LionBoost\Admin\Options;
use LionBoost\Engine\Cache\PurgeExpired\PurgeExpiredCache;
use LionBoost\Engine\Cache\PurgeExpired\Subscriber;

/**
 * Test class covering Subscriber::get_cache_lifespan
 * @uses   \LionBoost\Admin\Options
 * @uses   \LionBoost\Admin\Options_Data
 * @group  Subscriber
 */
class Test_GetCacheLifespan extends TestCase {

	private function getSubscriberInstance() {
		return new Subscriber(
			new Options_Data( ( new Options( 'lionboost_' ) )->get( 'settings' ) ),
			new PurgeExpiredCache( lionboost_get_constant( 'LIONBOOST_CACHE_PATH' ) )
		);
	}

	public function testShouldReturnLifespan() {
		update_option(
			'lionboost_settings',
			[
				'purge_cron_interval' => 10,
				'purge_cron_unit'     => HOUR_IN_SECONDS,
			]
		);

		$this->assertSame( 36000, $this->getSubscriberInstance()->get_cache_lifespan() );
	}

	public function testShouldReturnZeroWhenNoLifespan() {
		update_option(
			'lionboost_settings',
			[
				'purge_cron_interval' => 0,
				'purge_cron_unit'     => HOUR_IN_SECONDS,
			]
		);

		$this->assertSame( 0, $this->getSubscriberInstance()->get_cache_lifespan() );
	}

	public function testShouldReturnDefaultValueWhenIncorrect() {
		update_option(
			'lionboost_settings',
			[
				'purge_cron_interval' => - 10,
				'purge_cron_unit'     => '',
			]
		);

		$this->assertSame( 36000, $this->getSubscriberInstance()->get_cache_lifespan() );
	}
}
