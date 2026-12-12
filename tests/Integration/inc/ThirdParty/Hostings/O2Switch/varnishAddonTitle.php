<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\O2Switch;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\O2Switch::varnish_addon_title
 *
 * @group  O2Switch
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
