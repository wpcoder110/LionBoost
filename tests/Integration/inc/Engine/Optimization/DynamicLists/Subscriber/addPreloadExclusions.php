<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::add_preload_exclusions()
 *
 * @group  DynamicLists
 */
class Test_AddPreloadExclusions extends TestCase {

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_preload_exclude_urls', 'add_preload_exclusions', 10 );
	}

	public function tear_down() {
		delete_transient( 'lionboost_dynamic_lists' );

		$this->restoreWpHook( 'lionboost_preload_exclude_urls' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $original, $list, $expected ) {
		set_transient( 'lionboost_dynamic_lists', $list, HOUR_IN_SECONDS );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_preload_exclude_urls', $original )
		);
	}
}
