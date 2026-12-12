<?php

namespace LionBoost\Tests\Integration\inc\Addon\Cloudflare\Cloudflare;

use LionBoost\Addon\Cloudflare\API\Client;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Cloudflare::get_cloudflare_ips
 *
 * @group Cloudflare
 */
class TestGetCloudflareIps extends TestCase {
	// Not needed here: the settings trait's set_up() write to lionboost_settings triggers the
	// Cloudflare Subscriber's own real zone lookup before this test gets a chance to mock it.
	protected static $use_settings_trait = false;

	private $cloudflare;

	public function set_up() {
		parent::set_up();

		$container = apply_filters( 'lionboost_container', null );

		$this->cloudflare = $container->get( 'cloudflare' );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->config['http'] = [
			Client::CLOUDFLARE_API . '/ips' => $config['response'],
		];

		if ( $config['transient'] ) {
			set_transient( 'lionboost_cloudflare_ips', $config['transient'] );
		}

		$result = $this->cloudflare->get_cloudflare_ips();

		$this->assertNotFalse( get_transient( 'lionboost_cloudflare_ips' ) );
		$this->assertEquals(
			$expected,
			$result
		);
	}
}
