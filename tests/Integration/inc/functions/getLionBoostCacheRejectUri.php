<?php

namespace LionBoost\Tests\Integration\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering ::get_lionboost_cache_reject_uri
 *
 * @group Functions
 * @group Options
 */
class Test_GetLionBoostCacheRejectUri extends TestCase {
	private $cache_reject_uri;

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'update_option_lionboost_settings', '' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'update_option_lionboost_settings' );

		remove_filter( 'lionboost_cache_reject_uri', [ $this, 'filter_lionboost_cache_reject_uri' ] );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->mergeExistingSettingsAndUpdate( $config['options'] );

		Functions\when( 'lionboost_get_home_dirname' )->justReturn( $config['home_dirname'] );

		$this->cache_reject_uri = $config['filter_lionboost_cache_reject_uri'];

		add_filter( 'lionboost_cache_reject_uri', [ $this, 'filter_lionboost_cache_reject_uri' ] );

		$this->assertSame(
			$expected,
			get_lionboost_cache_reject_uri( true )
		);
	}

	public function filter_lionboost_cache_reject_uri() {
		return $this->cache_reject_uri;
	}
}
