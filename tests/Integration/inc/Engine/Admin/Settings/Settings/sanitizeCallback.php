<?php

namespace LionBoost\Tests\Integration\inc\Engine\Admin\Settings\Settings;

use WP_Error;
use LionBoost\Tests\Integration\AdminTestCase;

/**
 * Test class covering \LionBoost\Engine\Admin\Settings\Settings::sanitize_callback
 * Test class covering ::lionboost_validate_css
 *
 * @group  AdminOnly
 * @group  Settings
 */
class Test_SanitizeCallback extends AdminTestCase {
	const VALID_KEY_ENDPOINT = 'https://api.lionboost.me/valid_key.php';

	public function set_up() {
		parent::set_up();

		// The license check triggered by sanitize_callback() and lionboost_upgrader() is not
		// part of the behaviour under test.
		$this->config['http'] = [
			self::VALID_KEY_ENDPOINT => new WP_Error( 'http_request_failed', 'Mocked license check.' ),
		];

		// Don't trigger modules that depend on the current_screen hook.
		$this->unregisterAllCallbacks( 'current_screen' );

		set_current_screen( 'settings_page_lionboost' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'current_screen' );

		parent::tear_down();
	}
	/**
	 * @dataProvider addDNSPrefetchProvider
	 */
	public function testShouldSanitizeDNSPrefetchEntries( $input, $expected ) {
		self::removeDBHooks();
		$this->fireAdminInit();

		$output = apply_filters( 'sanitize_option_lionboost_settings', $input );

		$this->assertArrayHasKey( 'dns_prefetch', $output );
		$this->assertSame(
			$expected['dns_prefetch'],
			array_values( $output['dns_prefetch'] )
		);
	}

	/**
	 * @dataProvider addExcludeCSSProvider
	 */
	public function testShouldSanitizeExcludeCSS( $original, $sanitized ) {
		self::removeDBHooks();
		$this->fireAdminInit();

		$actual = apply_filters( 'sanitize_option_lionboost_settings', $original );
		$this->assertSame(
			array_values( $sanitized['exclude_css'] ),
			array_values( $actual['exclude_css'] )
		);
	}

	public function addExcludeCSSProvider() {
		return $this->getTestData( __DIR__, 'exclude-css' );
	}

	public function addDNSPrefetchProvider() {
		return $this->getTestData( __DIR__, 'dns-prefetch' );
	}

	public function addFontPreloadProvider() {
		return $this->getTestData( __DIR__, 'font-preload' );
	}
}
