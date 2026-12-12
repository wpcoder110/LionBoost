<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\PageBuilder\Elementor;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\PageBuilder\Elementor;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\PageBuilder\Elementor::is_activated
 *
 * @group Elementor
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests Elementor::is_activated() against the presence/absence of ELEMENTOR_VERSION.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['elementor_version'] ) {
			$this->constants['ELEMENTOR_VERSION'] = $config['elementor_version'];
		}

		$this->assertSame( $expected, Elementor::is_activated() );
	}
}
