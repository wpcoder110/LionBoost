<?php

namespace LionBoost\Tests\Unit\inc\Addon\Cloudflare\Auth\APIKey;

use LionBoost\Addon\Cloudflare\Auth\APIKey;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Auth\APIKey::get_headers
 *
 * @group Cloudflare
 */
class TestGetHeaders extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $credentials, $expected ) {
		$auth = new APIKey( $credentials['email'], $credentials['api_key'] );

		$this->assertSame(
			$expected,
			$auth->get_headers()
		);
	}
}
