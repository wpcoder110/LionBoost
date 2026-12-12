<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Ads\Adthrive;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\Tests\SettingsTrait;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Ads\Adthrive::add_delay_js_exclusion
 *
 * @group Adthrive
 * @group ThirdParty
 */
class Test_AddDelayJsExclusion extends TestCase {
	use SettingsTrait;

	private $delay_js;
	private $delay_js_exclusions;

	public function tear_down() {
		$this->tearDownSettings();
		remove_filter( 'pre_get_lionboost_option_delay_js', [ $this, 'set_delay_js' ] );
		remove_filter( 'pre_get_lionboost_option_delay_js_exclusions', [ $this, 'set_delay_js_exclusions' ] );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $settings, $expected ) {
		$this->mergeExistingSettingsAndUpdate( $settings );

		$this->delay_js = $settings['delay_js'];
		$this->delay_js_exclusions = $settings['delay_js_exclusions'];

		add_filter( 'pre_get_lionboost_option_delay_js', [ $this, 'set_delay_js' ] );
		add_filter( 'pre_get_lionboost_option_delay_js_exclusions', [ $this, 'set_delay_js_exclusions' ] );

		do_action( 'activate_adthrive-ads/adthrive-ads.php' );

		$options = get_option( 'lionboost_settings' );
		unset($options['cache_reject_uri']);

		$this->assertSame(
			$options,
			$expected
		);
	}

	public function set_delay_js() {
		return $this->delay_js;
	}

	public function set_delay_js_exclusions() {
		return $this->delay_js_exclusions;
	}
}
