<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::add_combine_js_excluded_inline
 *
 * @group  DynamicLists
 */
class Test_AddCombineJsExcludedInline extends TestCase {
	public function tear_down() {
		delete_transient( 'lionboost_dynamic_lists' );

		$this->restoreWpHook( 'lionboost_excluded_inline_js_content' );

		parent::tear_down();
	}

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_excluded_inline_js_content', 'add_combine_js_excluded_inline' );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $original, $list, $expected ) {
		set_transient( 'lionboost_dynamic_lists', $list, HOUR_IN_SECONDS );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_excluded_inline_js_content', $original )
		);
	}
}
