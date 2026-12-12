<?php

namespace LionBoost\Tests\Integration\inc\Engine\Preload\Subscriber;

use LionBoost\Tests\Integration\AdminTestCase;

/**
 * Test class covering \LionBoost\Engine\Preload\Subscriber::unlock_url
 *
 * @group Preload
 */
class Test_UnlockUrl extends AdminTestCase {
	public function set_up() {
		parent::set_up();

		self::installPreloadCacheTable();
	}

	public function tear_down() {
		self::uninstallPreloadCacheTable();

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected($config,$expected) {
		foreach ($config['data'] as $cache) {
			self::addCache($cache);
		}

		do_action('lionboost_preload_unlock_url', $config['url']);

		foreach ($expected['data'] as $cache) {
			$this->assertTrue(self::cacheFound($cache));
		}
	}
}
