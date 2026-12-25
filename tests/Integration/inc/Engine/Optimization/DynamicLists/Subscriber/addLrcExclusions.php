<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use Mockery;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::add_lrc_exclusions()
 *
 * @group  DynamicLists
 */
class Test_AddLrcExclusions extends TestCase {
	private $dynamic_lists;
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_lrc_exclusions', 'add_lrc_exclusions', 10 );
	}

	public function tear_down() {
		remove_filter( 'pre_transient_lionboost_dynamic_lists', [$this, 'set_dynamic_list'] );

		$this->restoreWpHook( 'lionboost_lrc_exclusions' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->dynamic_lists = $config['dynamic_lists'];
		add_filter( 'pre_transient_lionboost_dynamic_lists', [$this, 'set_dynamic_list'], 12 );

		$this->assertSame(
			$expected,
			wpm_apply_filters_typed('array', 'lionboost_lrc_exclusions', $config['exclusions'] )
		);
	}

	public function set_dynamic_list() {
		return $this->dynamic_lists;
	}
}
