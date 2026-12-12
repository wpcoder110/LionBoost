<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\GoogleFonts\Admin\Subscriber;

use LionBoost\Tests\Integration\AjaxTestCase;
use LionBoost\Tests\Integration\IsolateHookTrait;

/**
 * Test class covering \LionBoost\Engine\Optimization\GoogleFonts\Admin\Subscriber::enable_google_fonts
 * @uses   \LionBoost\Engine\Optimization\GoogleFonts\Admin\Settings::enable_google_fonts
 *
 * @group  AdminOnly
 * @group  GoogleFonts
 */
class Test_EnableGoogleFonts extends AjaxTestCase {
	use IsolateHookTrait;

	public function set_up() {
		parent::set_up();

		$options                        = get_option( 'lionboost_settings', [] );
		$options['minify_google_fonts'] = 0;
		update_option( 'lionboost_settings', $options );

		$this->unregisterAllCallbacks( 'admin_init' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'admin_init' );

		parent::tear_down();
	}

	/**
	 * @dataProvider provideTestData
	 */
	public function testShouldCallEnableGoogleFonts( $is_user_auth ) {
		$this->action = 'lionboost_enable_google_fonts';

		if ( $is_user_auth ) {
			wp_set_current_user( static::factory()->user->create( [ 'role' => 'administrator' ] ) );
		} else {
			wp_set_current_user( static::factory()->user->create( [ 'role' => 'editor' ] ) );
		}

		$_POST['nonce'] = wp_create_nonce( 'lionboost-ajax' );

		$this->expectException( 'WPAjaxDieContinueException' );

		$this->_handleAjax( $this->action );

		$response = json_decode( $this->_last_response );

		$options   = get_option( 'lionboost_settings' );
		$gf_minify = $options['minify_google_fonts'];

		if ( $is_user_auth ) {
			$this->assertTrue( $response->success );
			$this->assertEquals( 1, $gf_minify );
		} else {
			$this->assertFalse( $response->success );
			$this->assertEquals( 0, $gf_minify );
		}
	}

	public function provideTestData() {
		return $this->getTestData( __DIR__, 'enableGoogleFonts' );
	}
}
