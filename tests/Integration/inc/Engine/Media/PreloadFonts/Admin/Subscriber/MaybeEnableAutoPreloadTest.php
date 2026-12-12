<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\PreloadFonts\Admin\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\PreloadFonts\Admin\Subscriber::maybe_enable_auto_preload_fonts
 *
 * @group AdminOnly
 * @group PreloadFonts
 * @group PreloadFontsAdminSubscriber
 */
class Test_MaybeEnableAutoPreloadFonts extends TestCase {

	public function set_up() {
		parent::set_up();

		$this->setUpSettings();

		$this->unregisterAllCallbacksExcept( 'lionboost_upgrade', 'maybe_enable_auto_preload_fonts', 9 );

	}

	public function tear_down() {
		$this->tearDownSettings();
		$this->restoreWpHook( 'lionboost_upgrade' );
		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config, $expected ) {
		$this->mergeExistingSettingsAndUpdate( $config['options'] );

		do_action( 'lionboost_upgrade', $config['new'], $config['old'] );

		$options = get_option( 'lionboost_settings' );

		foreach ( $expected['options'] as $key => $value ) {
			$this->assertArrayHasKey( $key, $options );
			$this->assertSame( $value, $options[ $key ] );
		}

	}

}
