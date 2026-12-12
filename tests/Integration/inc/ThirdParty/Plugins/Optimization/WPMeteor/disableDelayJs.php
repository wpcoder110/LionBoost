<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\WPMeteor;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\WPMeteor::disable_delay_js
 *
 * @group WPMeteor
 * @group ThirdParty
 */
class Test_DisableDelayJs extends TestCase {
	public function testShouldReturnExpected() {
		do_action( 'activate_wp-meteor/wp-meteor.php' );

		$options = get_option( 'lionboost_settings' );

		$this->assertSame(
			0,
			$options['delay_js']
		);
	}
}
