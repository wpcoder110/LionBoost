<?php

namespace LionBoost\Tests\Integration\inc\functions;

use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::lionboost_extract_url_component
 * @group Functions
 */
class Test_LionBoostExtractUrlComponent extends TestCase {

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpectedUrlComponent( $url, $component, $expected ) {
		$this->assertSame( $expected, lionboost_extract_url_component( $url, $component ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'lionboostExtractUrlComponent' );
	}
}
