<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Optimization\Ezoic;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Optimization\Ezoic::add_conflict
 *
 * @group Ezoic
 * @group ThirdParty
 */
class Test_AddConflict extends TestCase {
	public function testShouldReturnExpected() {
		$plugins  = [];
		$expected = [
			'ezoic' => 'ezoic-integration/ezoic-integration.php',
		];

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_plugins_to_deactivate', $plugins )
		);
	}
}
