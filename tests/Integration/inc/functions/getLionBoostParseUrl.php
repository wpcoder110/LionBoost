<?php

namespace LionBoost\Tests\Integration\inc\functions;

use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::get_lionboost_parse_url
 * @group  Functions
 * @group  Posts
 */
class Test_GetLionBoostParseUrls extends TestCase {

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpectedParsedUrl( $url, $expected ) {
		$this->assertSame( $expected, get_lionboost_parse_url( $url ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'getLionBoostParseUrl' );
	}
}
