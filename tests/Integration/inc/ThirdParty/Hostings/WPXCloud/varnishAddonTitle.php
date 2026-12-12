<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPXCloud;

use LionBoost\ThirdParty\Hostings\WPXCloud;
use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPXCloud::varnish_addon_title
 * @group WPXCloud
 */
class Test_VarnishAddonTitle extends TestCase {
	public function tear_down() {
		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDisplayVarnishTitleWithWPXCloud( $settings, $expected ) {

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_varnish_field_settings', $settings )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'varnishAddonTitle' );
	}
}
