<?php
namespace LionBoost\Tests\Unit\inc\_3rd_party\plugins\i18n\Polylang;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Tests\Fixtures\Polylang\Polylang_Options_Stub;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering the filters the Polylang integration registers when it is loaded
 * @group ThirdParty
 * @group Polylang
 */
class Test_loadPolylang extends TestCase {
	/**
	 * Loading registers filters once, so each case needs a process of its own.
	 *
	 * @dataProvider providerTestData
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 *
	 * @param array $settings What Polylang is holding.
	 * @param array $expected Which filters the load has to register.
	 *
	 * @return void
	 */
	public function testShouldRegisterWhatTheSettingsAskFor( $settings, $expected ) {
		$this->expectFilter( 'lionboost_cache_mandatory_cookies', $expected['mandatory_cookie'], 'lionboost_add_polylang_mandatory_cookie' );
		$this->expectFilter( 'lionboost_cache_dynamic_cookies', $expected['dynamic_cookie'], 'lionboost_add_polylang_dynamic_cookie' );

		if ( $expected['mod_rewrite_off'] ) {
			Filters\expectAdded( 'lionboost_htaccess_mod_rewrite' )->with( '__return_false', 74 );
		} else {
			Filters\expectAdded( 'lionboost_htaccess_mod_rewrite' )->never();
		}

		define( 'POLYLANG_VERSION', '3.7' );

		Functions\when( 'PLL' )->justReturn( (object) [ 'options' => new Polylang_Options_Stub( $settings ) ] );

		require LIONBOOST_PLUGIN_ROOT . 'inc/3rd-party/plugins/i18n/polylang.php';
	}


	private function expectFilter( $filter, $added, $callback ) {
		if ( $added ) {
			Filters\expectAdded( $filter )->with( $callback );
		} else {
			Filters\expectAdded( $filter )->never();
		}
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'loadPolylang' );
	}
}
