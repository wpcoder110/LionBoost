<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Optimization\RocketLazyLoad;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\Optimization\RocketLazyLoad;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\RocketLazyLoad::is_activated
 *
 * @group RocketLazyLoad
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests RocketLazyLoad::is_activated() against the presence/absence of ROCKET_LL_VERSION.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['lionboost_ll_version'] ) {
			$this->constants['ROCKET_LL_VERSION'] = $config['lionboost_ll_version'];
		}

		$this->assertSame( $expected, RocketLazyLoad::is_activated() );
	}
}
