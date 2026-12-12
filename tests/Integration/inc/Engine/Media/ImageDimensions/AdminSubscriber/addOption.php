<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\ImageDimensions\AdminSubscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\ImageDimensions\AdminSubscriber::add_option
 *
 * @group  AdminOnly
 * @group  ImageDimensions
 */
class Test_AddOption extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_first_install_options', 'add_option', 14 );
	}

	public function tear_down() {
		$this->restoreWpHook( 'lionboost_first_install_options' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpectedForFirstInstallOptions( $input, $expected ) {
		$options = isset( $input['options'] )  ? $input['options']  : [];

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_first_install_options', $options )
		);

	}
}
