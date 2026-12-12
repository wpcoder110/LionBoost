<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use WPMedia\PHPUnit\Unit\TestCase;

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
		if ( strpos( $url, 'http' ) === false ) {
			Functions\expect( 'set_url_scheme' )
				->once()
				->andReturnUsing(
					function ( $url ) {
						return "http:{$url}";
					}
				);
		} else {
			Functions\expect( 'set_url_scheme' )->never();
		}
		$this->assertSame( $expected, lionboost_add_url_protocol( $url ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'lionboostAddUrlProtocol' );
	}
}
