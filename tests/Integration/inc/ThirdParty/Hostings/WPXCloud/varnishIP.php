<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPXCloud;

use LionBoost\ThirdParty\Hostings\WPXCloud;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPXCloud::varnish_ip
 * @group WPXCloud
 */
class Test_VarnishIP extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnWPXCloudVarnishIP( $varnish_ip, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_varnish_ip', $varnish_ip )
		);
	}

}
