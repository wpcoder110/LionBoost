<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Dreampress;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Dreampress;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Dreampress::set_varnish_host
 *
 * @group  Dreampress
 * @group  ThirdParty
 */
class Test_SetVarnishHost extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $hosts, $expected ) {
		$dreampress = new Dreampress();

		$this->assertSame(
			$expected,
			$dreampress->set_varnish_host( $hosts )
		);
	}
}
