<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::add_js_exclude_files()
 *
 * @group  DynamicLists
 */
class Test_AddJsExcludeFiles extends TestCase {

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_exclude_js', 'add_js_exclude_files', 10 );
	}

	public function tear_down() {
		delete_transient( 'lionboost_dynamic_lists' );

		$this->restoreWpHook( 'lionboost_exclude_js' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $original, $list, $expected ) {
		set_transient( 'lionboost_dynamic_lists', $list, HOUR_IN_SECONDS );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_exclude_js', $original )
		);
	}
}
