<?php

namespace LionBoost\Tests\Integration\inc\functions;

use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::lionboost_is_plugin_active_for_network
 * @group  Options
 * @group  Functions
 */
class Test_LionBoostIsPluginActiveForNetwork extends TestCase {
	protected $config;

	public function set_up() {
		parent::set_up();

		if ( empty( $this->config ) ) {
			$this->loadConfig();
		}

		update_site_option( 'active_sitewide_plugins', $this->config['active_sitewide_plugins'] );
	}

	public function testShouldReturnFalseWhenNotMultisite() {
		$this->assertFalse( lionboost_is_plugin_active_for_network( 'lionboost/lionboost.php' ) );
	}

	/**
	 * @dataProvider providerTestData
	 * @group        Multisite
	 */
	public function testShouldReturnCorrectState( $plugin, $expected ) {
		$this->assertSame( $this->config['active_sitewide_plugins'], get_site_option( 'active_sitewide_plugins' ) );
		$this->assertSame( $expected, lionboost_is_plugin_active_for_network( $plugin ) );
	}

	public function providerTestData() {
		if ( empty( $this->config ) ) {
			$this->loadConfig();
		}

		return $this->config['test_data'];
	}

	private function loadConfig() {
		$this->config = $this->getTestData( __DIR__, 'lionboostIsPluginActiveForNetwork' );
	}
}
