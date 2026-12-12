<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\WPXCloud;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\WPXCloud;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPXCloud::append_cache_control_header
 *
 * @group  WPXCloud
 */
class Test_AppendCacheControlHeader extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $expected ) {
		$wpx_cloud = new WPXCloud();

		$this->assertSame(
			$expected,
			$wpx_cloud->append_cache_control_header()
		);
	}
}
