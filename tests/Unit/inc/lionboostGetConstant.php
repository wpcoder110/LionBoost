<?php

namespace LionBoost\Tests\Unit\inc;

use Brain\Monkey;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * Test class covering ::lionboost_has_constant
 * @uses  ::lionboost_get_constant
 * @group Init
 * @group Constants
 */
class Test_LionBoostGetConstant extends TestCase {

	public static function setUpBeforeClass() : void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/constants.php';
	}

	public function testShouldMockConstants() {
		Monkey\Functions\expect( 'lionboost_get_constant' )
			->ordered()
			->once()
			->with( 'THIS_CONSTANT_DOES_NOT_EXIST' )
			->andReturn( 'Hello World' )
			->andAlsoExpectIt()
			->once()
			->with( 'LIONBOOST_PLUGIN_ROOT' )
			->andReturn( 'Hello World' );

		$this->assertSame( 'Hello World', lionboost_get_constant( 'THIS_CONSTANT_DOES_NOT_EXIST' ) );
		$this->assertSame( 'Hello World', lionboost_get_constant( 'LIONBOOST_PLUGIN_ROOT' ) );
	}

	public function testShouldReturnDefaultWhenConstantNotDefined() {
		$this->assertNull( lionboost_get_constant( 'THIS_CONSTANT_DOES_NOT_EXIST' ) );
		$this->assertSame( 'Hello World', lionboost_get_constant( 'THIS_CONSTANT_DOES_NOT_EXIST', 'Hello World' ) );
	}

	public function testShouldReturnConstantWhenDefined() {
		$this->assertSame( LIONBOOST_PLUGIN_ROOT, lionboost_get_constant( 'LIONBOOST_PLUGIN_ROOT' ) );
		$this->assertSame( LIONBOOST_TESTS_FIXTURES_DIR, lionboost_get_constant( 'LIONBOOST_TESTS_FIXTURES_DIR' ) );
	}
}
