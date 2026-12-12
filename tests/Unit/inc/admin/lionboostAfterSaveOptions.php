<?php

namespace LionBoost\Tests\Unit\inc\admin;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_after_save_options
 *
 * @group admin
 * @group Options
 * @group SaveOptions
 */
class Test_LionBoostAfterSaveOptions extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/admin/lionboostAfterSaveOptions.php';
	private $expected;

	protected function setUp(): void {
		parent::setUp();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/admin/options.php';

		Functions\when( 'wp_json_encode' )->alias(
			function ( $data, $options = 0, $depth = 512 ) {
				return json_encode( $data, $options, $depth );
			}
		);
	}

	protected function tearDown(): void {
		unset( $_POST['lionboost_after_save_options'] );
		$this->expected = [];

		parent::tearDown();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldTriggerCleaningsWhenOptionsChange( $settings, $expected ) {
		$this->expected = $expected;
		$this->lionboost_clean_domain();
		$this->lionboost_clean_minify();
		$this->flush_lionboost_htaccess();
		$this->lionboost_generate_advanced_cache_file();
		$this->lionboost_generate_config_file();
		$this->set_transient();

		// Run it.
		lionboost_after_save_options( $this->config['settings'], $settings );
	}

	private function lionboost_clean_domain() {
		if ( isset( $this->expected['lionboost_clean_domain'] ) ) {
			Functions\expect( 'lionboost_clean_domain' )->once()->andReturnNull();
		} else {
			Functions\expect( 'lionboost_clean_domain' )->never();
		}
	}

	private function lionboost_clean_minify() {
		if ( isset( $this->expected['lionboost_clean_minify'] ) ) {
			Functions\expect( 'lionboost_clean_minify' )->once()->with( 'js' )->andReturnNull();
		} else {
			Functions\expect( 'lionboost_clean_minify' )->never();
		}
	}

	private function flush_lionboost_htaccess() {
		if ( isset( $this->expected['flush_lionboost_htaccess'] ) ) {
			Functions\expect( 'flush_lionboost_htaccess' )->once()->withNoArgs()->andReturnNull();
		} else {
			Functions\expect( 'flush_lionboost_htaccess' )->never();
		}
	}

	private function lionboost_generate_advanced_cache_file() {
		if ( isset( $this->expected['lionboost_generate_advanced_cache_file'] ) ) {
			$_POST['lionboost_after_save_options'] = true;
			Functions\expect( 'lionboost_generate_advanced_cache_file' )->once()->andReturnNull();
		} else {
			Functions\expect( 'lionboost_generate_advanced_cache_file' )->never();
		}
	}

	private function lionboost_generate_config_file() {
		if ( isset( $this->expected['lionboost_generate_config_file'] ) ) {
			Functions\expect( 'lionboost_generate_config_file' )->once()->andReturnNull();
		} else {
			Functions\expect( 'lionboost_generate_config_file' )->never();
		}
	}

	private function set_transient() {
		if ( isset( $this->expected['set_transient'] ) ) {
			Functions\expect( 'set_transient' )->with( 'lionboost_analytics_optin', 1 )->andReturnNull();
		} else {
			Functions\expect( 'set_transient' )->with( 'lionboost_analytics_optin', 1 )->never();
		}
	}
}
