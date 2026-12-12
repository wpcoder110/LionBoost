<?php

namespace LionBoost\Tests\Integration\inc\functions;

use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::lionboost_add_url_protocol
 * @group  Functions
 * @group  Formatting
 */
class Test_LionBoostAddUrlProtocol extends TestCase {

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpectedParsedUrl( $url, $expected ) {
		$this->assertSame( $expected, lionboost_add_url_protocol( $url ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'lionboostAddUrlProtocol' );
	}
}
