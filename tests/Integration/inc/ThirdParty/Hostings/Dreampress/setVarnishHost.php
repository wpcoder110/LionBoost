<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Dreampress;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Dreampress::set_varnish_host
 *
 * @group  Dreampress
 * @group  ThirdParty
 */
class Test_VarnishHost extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $hosts, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_varnish_ip', $hosts )
		);
	}
}
