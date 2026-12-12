<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\AdvancedCache;

use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\AdvancedCache::activate
 *
 * @group  AdvancedCache
 */
class Test_Activate extends TestCase {
	public function testShouldSetCorrectHooks() {
		$advanced_cache = new AdvancedCache( 'http://path/to/filesystem', null );

		$advanced_cache->activate();

		$this->assertEquals(
			10,
			has_action( 'lionboost_activation', [ $advanced_cache, 'update_advanced_cache' ] )
		);
	}
}
