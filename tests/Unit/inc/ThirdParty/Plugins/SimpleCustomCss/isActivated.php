<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\SimpleCustomCss;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\SimpleCustomCss;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\SimpleCustomCss::is_activated
 *
 * @group SimpleCustomCss
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests SimpleCustomCss::is_activated() against the presence/absence of SCCSS_FILE.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['sccss_file'] ) {
			$this->constants['SCCSS_FILE'] = $config['sccss_file'];
		}

		$this->assertSame( $expected, SimpleCustomCss::is_activated() );
	}
}
