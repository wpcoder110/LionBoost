<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\ConvertPlug;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\ConvertPlug;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\ConvertPlug::is_activated
 *
 * @group ConvertPlug
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests ConvertPlug::is_activated() against the presence/absence of CP_VERSION.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['cp_version'] ) {
			$this->constants['CP_VERSION'] = $config['cp_version'];
		}

		$this->assertSame( $expected, ConvertPlug::is_activated() );
	}
}
