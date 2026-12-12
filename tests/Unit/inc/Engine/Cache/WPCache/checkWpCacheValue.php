<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\WPCache;

use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\WPCache::check_wp_cache_value
 *
 * @group WPCache
 */
class Test_CheckWpCacheValue extends TestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldMaybeAddWpCacheConstant( $wp_cache, $expected ) {
		$this->wp_cache_constant = $wp_cache;

		$wp_cache = new WPCache( null );

		$this->assertSame(
			$expected,
			$wp_cache->check_wp_cache_value()
		);
	}
}
