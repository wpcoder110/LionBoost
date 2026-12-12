<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Ads\Adthrive;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Plugins\Ads\Adthrive;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Ads\Adthrive::add_delay_js_exclusion
 *
 * @group Adthrive
 * @group ThirdParty
 */
class Test_AddDelayJsExclusion extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $settings, $expected ) {
		$adthrive = new Adthrive();

		Functions\expect( 'get_option' )
			->once()
			->with( 'lionboost_settings', [] )
			->andReturn( $settings );

		Functions\expect( 'update_option' )
			->atMost()
			->once()
			->with( 'lionboost_settings', $expected );

		$adthrive->add_delay_js_exclusion();
	}
}
