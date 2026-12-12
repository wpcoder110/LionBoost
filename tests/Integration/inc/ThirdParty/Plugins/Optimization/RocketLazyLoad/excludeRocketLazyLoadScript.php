<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\RocketLazyLoad;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\ThirdParty\Plugins\Optimization\RocketLazyLoad::exclude_lionboost_lazyload_script
 * 
 * @group RocketLazyLoad
 */
class Test_ExcludeRocketLazyLoadScript extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $excluded, $expected ) {
		$this->assertSame( $expected, apply_filters( 'lionboost_delay_js_exclusions', $excluded ) );
	}
}
