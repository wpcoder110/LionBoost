<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\WPCache;

use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\AdvancedCache::deactivate
 *
 * @group  WPCache
 */
class Test_Deactivate extends TestCase {
	public function testShouldSetCorrectHooks() {
		$wp_cache = new WPCache( null );

		$wp_cache->deactivate();

		$this->assertEquals(
			10,
			has_action( 'lionboost_deactivation', [ $wp_cache, 'update_wp_cache' ] )
		);

		$this->assertEquals(
			10,
			has_action( 'lionboost_prevent_deactivation', [ $wp_cache, 'maybe_prevent_deactivation' ] )
		);
	}
}
