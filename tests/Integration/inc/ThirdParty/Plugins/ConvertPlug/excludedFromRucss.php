<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\ConvertPlug;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering  \LionBoost\ThirdParty\Plugins\ConvertPlug::excluded_from_rucss
 * @group   ConvertPlug
 */
class Test_ExcludedFromRucss extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->assertSame( $expected, apply_filters( 'lionboost_rucss_inline_atts_exclusions', $config['excluded'] ));
	}

}
