<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\WPCache;

use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\WPCache::update_wp_cache
 *
 * @group  WPCache
 */
class Test_UpdateWPCache extends TestCase {
	public function testShouldBailOutWhenNotRockedValidKey() {
		$wp_cache = new WPCache( null );

		Functions\expect( 'lionboost_valid_key' )
			->once()
			->andReturn( false );

		$wp_cache->update_wp_cache();
	}

	public function testShouldCallSetCacheConstant() {
		$wp_cache = new WPCache( null );

		Functions\expect( 'lionboost_valid_key' )
			->once()
			->andReturn( true );
		Functions\expect( 'current_user_can' )->once();

		$wp_cache->update_wp_cache();
	}
}
