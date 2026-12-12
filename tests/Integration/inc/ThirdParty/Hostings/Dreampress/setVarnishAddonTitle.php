<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Dreampress;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Dreampress::set_varnish_addon_title
 *
 * @group  Dreampress
 * @group  ThirdParty
 */
class Test_VarnishAddonTitle extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $settings, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_varnish_field_settings', $settings )
		);
	}
}
