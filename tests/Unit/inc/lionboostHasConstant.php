<?php

namespace LionBoost\Tests\Unit\inc;

use Brain\Monkey;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * Test class covering ::lionboost_has_constant
 * @group Init
 * @group Constants
 */
class Test_LionBoostHasConstant extends TestCase {

	public static function setUpBeforeClass() : void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/constants.php';
	}

	public function testShouldMockConstants() {
		Monkey\Functions\expect( 'lionboost_has_constant' )
			->ordered()
			->once()
			->with( 'THIS_CONSTANT_DOES_NOT_EXIST' )
			->andReturn( true )
			->andAlsoExpectIt()
			->once()
			->with( 'LIONBOOST_PLUGIN_ROOT' )
			->andReturn( false );

		$this->assertTrue( lionboost_has_constant( 'THIS_CONSTANT_DOES_NOT_EXIST' ) );
		// This constant is defined in the test suite's bootstrapping.
		$this->assertFalse( lionboost_has_constant( 'LIONBOOST_PLUGIN_ROOT' ) );
	}

	public function testShouldReturnFalseWhenConstantNotDefined() {
		$this->assertFalse( lionboost_has_constant( 'THIS_CONSTANT_DOES_NOT_EXIST' ) );
	}

	public function testShouldReturnTrueWhenConstantIsDefined() {
		$this->assertTrue( lionboost_has_constant( 'LIONBOOST_PLUGIN_ROOT' ) );
		$this->assertTrue( lionboost_has_constant( 'LIONBOOST_TESTS_FIXTURES_DIR' ) );
	}
}
