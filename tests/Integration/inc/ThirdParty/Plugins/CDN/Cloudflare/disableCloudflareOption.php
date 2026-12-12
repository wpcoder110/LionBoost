<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\CDN\Cloudflare;

use LionBoost\Admin\Options;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\CDN\Cloudflare::disable_cloudflare_option
 *
 * @group ThirdParty
 * @group CloudflarePlugin
 */
class TestDisableCloudflareOption extends TestCase {
	/**
	 * @var Options_Data
	 */
	protected $options;

	/**
	 * @var Options
	 */
	protected $options_api;

	public function set_up() {
		parent::set_up();

		$container         = apply_filters( 'lionboost_container', null );
		$this->options     = $container->get( 'options' );
		$this->options_api = $container->get( 'options_api' );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config ) {
		Functions\expect( 'is_plugin_active' )->andReturn( $config['plugin_active'] );

		do_action( 'enable_cloudflare/cloudflare.php' );

		$settings = $this->options_api->get( 'settings' );

		$this->options->set_values( $settings );

		$this->assertFalse( $this->options->get( 'do_cloudflare', false ) );
	}
}
