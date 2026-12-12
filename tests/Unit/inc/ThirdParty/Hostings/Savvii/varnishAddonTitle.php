<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Savvii;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Hostings\Savvii;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Savvii::varnish_addon_title
 * @group Savvii
 * @group ThirdParty
 */
class Test_VarnishAddonTitle extends TestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDisplayVarnishTitleWithSavvii( $settings, $expected ) {
		$savvii = new Savvii();

		$this->assertSame(
			$expected,
			$savvii->varnish_addon_title( $settings )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'varnishAddonTitle' );
	}
}
