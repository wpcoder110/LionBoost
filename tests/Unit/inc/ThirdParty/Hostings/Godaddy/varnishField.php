<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Godaddy;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Godaddy;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Godaddy::varnish_field
 *
 * @group  Godaddy
 * @group  ThirdParty
 */
class Test_VarnishField extends TestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $settings, $expected ) {
		$godaddy = new Godaddy();

		$this->assertSame(
			$expected,
			$godaddy->varnish_field( $settings )
		);
	}
}
