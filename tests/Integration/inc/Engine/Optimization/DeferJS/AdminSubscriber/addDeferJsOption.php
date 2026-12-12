<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DeferJS\AdminSubscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\AdminSubscriber::add_defer_js_option
 *
 * @group  AdminOnly
 * @group  DeferJS
 */
class Test_AddDeferJsOption extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_first_install_options', 'add_defer_js_option' );
	}

	public function tear_down() {
		parent::tear_down();

		$this->restoreWpHook( 'lionboost_first_install_options' );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpectedForFirstInstallOptions( $input, $expected ) {
		$options  = isset( $input['options'] )  ? $input['options']  : [];

		$actual = apply_filters( 'lionboost_first_install_options', $options );

		$this->assertSame( $expected, $actual );

	}
}
