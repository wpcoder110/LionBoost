<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\PreconnectExternalDomains\OriginTrait;

use LionBoost\Engine\Media\PreconnectExternalDomains\OriginTrait;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering LionBoost\Engine\Media\PreconnectExternalDomains\OriginTrait::get_origin
 *
 * @group PreconnectExternalDomains
 */
class Test_GetOrigin extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $url, $expected ) {
		$this->stubWpParseUrl();

		$subject = new class() {
			use OriginTrait;
		};

		$method = $this->get_reflective_method( 'get_origin', get_class( $subject ) );

		$this->assertSame( $expected, $method->invoke( $subject, $url ) );
	}
}
