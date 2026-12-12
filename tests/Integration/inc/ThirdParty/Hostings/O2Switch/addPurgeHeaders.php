<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\O2Switch;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Hostings\O2Switch;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\O2Switch::add_purge_headers
 *
 * @group  O2Switch
 * @group  ThirdParty
 */
class Test_AddPurgeHeaders extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $input, $expected ) {
		$constants = isset( $input['constants'] ) ? $input['constants'] : [] ;
		foreach ( $constants as $constant => $value ) {
			$this->constants[$constant] = $value;
		}

		$headers = isset( $input['headers'] ) ? $input['headers'] : [] ;

		$this->assertSame(
			$expected,
			apply_filters('lionboost_varnish_purge_headers', $headers)
		);
	}
}
