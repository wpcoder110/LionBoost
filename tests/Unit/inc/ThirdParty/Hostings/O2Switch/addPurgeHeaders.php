<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\O2Switch;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\O2Switch;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\O2Switch::add_purge_headers
 *
 * @group  O2Switch
 * @group  ThirdParty
 */
class Test_AddPurgeHeaders extends TestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $input, $expected ) {
		$constants = isset( $input['constants'] ) ? $input['constants'] : [] ;
		foreach ( $constants as $constant => $value ) {
			$this->constants[$constant] = $value;
		}

		$headers = isset( $input['headers'] ) ? $input['headers'] : [] ;

		$o2switch = new O2Switch();

		$this->assertSame(
			$expected,
			$o2switch->add_purge_headers( $headers )
		);
	}
}
