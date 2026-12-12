<?php
namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering ::get_lionboost_cache_dynamic_cookies
 *
 * @group Functions
 * @group Options
 */
class Test_GetLionBoostCacheDynamicCookies extends TestCase {
	/**
	 * Checks the list the plugin builds the cache file name from.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   What the filter returns.
	 * @param array $expected What the function returns for it.
	 *
	 * @return void
	 */
	public function testShouldGetLionBoostCacheDynamicCookies( $config, $expected ) {
		Functions\expect( 'apply_filters' )
			->once()
			->with( 'lionboost_cache_dynamic_cookies', [] )
			->andReturn( $config['filter'] );

		$this->assertSame( $expected, get_lionboost_cache_dynamic_cookies() );
	}
}
