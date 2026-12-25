<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::add_incompatible_plugins_to_deactivate
 *
 * @group DynamicLists
 */
class Test_AddIncompatiblePluginsToDeactivate extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_plugins_to_deactivate', 'add_incompatible_plugins_to_deactivate', 10 );
	}

	public function tear_down() {
		delete_transient( 'lionboost_dynamic_lists_incompatible_plugins' );

		$this->restoreWpHook( 'lionboost_plugins_to_deactivate' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $original, $plugins_list, $expected ) {
		set_transient( 'lionboost_dynamic_lists_incompatible_plugins', $plugins_list, HOUR_IN_SECONDS );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_plugins_to_deactivate', $original )
		);
	}
}
