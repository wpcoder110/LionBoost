<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Dreampress;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Dreampress;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Dreampress::set_varnish_addon_title
 *
 * @group  Dreampress
 * @group  ThirdParty
 */
class Test_SetVarnishAddonTitle extends TestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $settings, $expected ) {
		$dreampress = new Dreampress();

		$this->assertSame(
			$expected,
			$dreampress->set_varnish_addon_title( $settings )
		);
	}
}
