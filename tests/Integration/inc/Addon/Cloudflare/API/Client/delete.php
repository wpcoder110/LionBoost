<?php

namespace LionBoost\Tests\Integration\inc\Addon\Cloudflare\API\Client;

use WP_Error;
use LionBoost\Addon\Cloudflare\API\Client;
use LionBoost\Addon\Cloudflare\Auth\APIKey;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\API\Client::delete
 *
 * @group Cloudflare
 */
class TestDelete extends TestCase {
	// Not needed here: the settings trait's set_up() write to lionboost_settings triggers the
	// Cloudflare Subscriber's own real zone lookup before this test gets a chance to mock it.
	protected static $use_settings_trait = false;

	protected $lionboost_version = '3.13';

	public function tear_down() {
		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->config['http'] = [
			Client::CLOUDFLARE_API . $config['path'] => $config['response'],
		];

		$auth = new APIKey( $config['email'], $config['api_key'] );
		$client = new Client( $auth );
		$result = $client->delete( $config['path'], $config['data'] );

		if ( 'error' === $expected['result'] ) {
			$this->assertInstanceOf( WP_Error::class, $result );

				$this->assertSame(
					$expected['error_code'],
					$result->get_error_code()
				);
		} else {
			$this->assertSame(
				$expected['result'],
				$result
			);
		}
	}
}
