<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Godaddy;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Godaddy::varnish_field
 *
 * @group  Godaddy
 * @group  ThirdParty
 */
class Test_VarnishField extends TestCase {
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
