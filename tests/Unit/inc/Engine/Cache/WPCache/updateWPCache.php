<?php
namespace LionBoost\Tests\Unit\inc\Engine\Cache\WPCache;

use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\WPCache::update_wp_cache
 * @uses   \LionBoost\Engine\Cache\WPCache::set_wp_cache_constant
 *
 * @group  WPCache
 */
class Test_UpdateWPCache extends TestCase {

	public function testShouldCallSetCacheConstant() {
		$wp_cache = new WPCache( null );

		Functions\expect( 'current_user_can' )->once()->andReturn( false );

		$wp_cache->update_wp_cache();
	}

	/**
	 * @group Multisite
	 */
	public function testShouldNotUpdateWhenMultisiteAndSitesNotZero() {
		$wp_cache = new WPCache( null );

		Functions\when( 'current_filter' )->justReturn( 'lionboost_deactivation' );
		Functions\when( 'is_multisite' )->justReturn( true );
		Functions\expect( 'current_user_can' )->never();

		$wp_cache->update_wp_cache( 1 );
	}
}
