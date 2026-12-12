<?php

namespace LionBoost\Tests\Integration\inc\Addon\Cloudflare\Cloudflare;

use WP_Error;
use LionBoost\Addon\Cloudflare\API\Client;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Cloudflare::is_auth_valid
 *
 * @group Cloudflare
 */
class TestIsAuthValid extends TestCase {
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
			Client::CLOUDFLARE_API . "zones/{$config['zone_id']}" => $config['response'],
		];

		$result = $this->cloudflare->is_auth_valid( $config['zone_id'] );

		if ( 'error' === $expected ) {
			$this->assertInstanceOf(
				WP_Error::class,
				$result
			);
		} else {
			$this->assertTrue( $result );
		}
	}
}
