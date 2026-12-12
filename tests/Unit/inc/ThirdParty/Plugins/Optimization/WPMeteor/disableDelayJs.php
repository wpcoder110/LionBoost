<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Optimization\WPMeteor;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Plugins\Optimization\WPMeteor;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\WPMeteor::disable_delay_js
 *
 * @group WPMeteor
 * @group ThirdParty
 */
class Test_DisableDelayJs extends TestCase {
	public function testShouldReturnExpected() {
		$meteor = new WPMeteor();

		Functions\expect( 'get_option' )
			->once()
			->with( 'lionboost_settings', [] )
			->andReturn( [] );

		Functions\expect( 'update_option' )
			->once()
			->with( 'lionboost_settings', [
				'delay_js' => 0
			] );

		$meteor->disable_delay_js();
	}
}
