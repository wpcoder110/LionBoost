<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\WPCache;

use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\AdvancedCache::activate
 *
 * @group  WPCache
 */
class Test_Activate extends TestCase {
	public function testShouldSetCorrectHooks() {
		$wp_cache = new WPCache( null );

		$wp_cache->activate();

		$this->assertEquals(
			10,
			has_action( 'lionboost_activation', [ $wp_cache, 'update_wp_cache' ] )
		);
	}
}
