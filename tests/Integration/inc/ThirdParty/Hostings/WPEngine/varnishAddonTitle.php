<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPEngine;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPEngine::varnish_addon_title
 *
 * @group  WPEngine
 * @group  ThirdParty
 */
class Test_VarnishAddonTitle extends TestCase {
	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDisplayVarnishTitleWithCloudways( $settings, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_varnish_field_settings', $settings )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'varnishAddonTitle' );
	}
}
