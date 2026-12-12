<?php

namespace LionBoost\Tests\Unit\inc\API;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering ::lionboost_bypass
 * @group API
 */
class Bypass extends TestCase {
	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/API/bypass.php';
	}

	protected function setUp(): void {
		parent::setUp();
	}

	protected function tearDown(): void {
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $query_vars, $expected ) {
		$_GET = $query_vars;

		if ( $expected ) {
			$this->assertTrue( lionboost_bypass() );
		} else {
			$this->assertFalse( lionboost_bypass() );
		}
	}
}
