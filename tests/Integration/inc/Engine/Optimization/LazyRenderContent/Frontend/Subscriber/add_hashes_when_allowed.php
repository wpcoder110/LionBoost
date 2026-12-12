<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\LazyRenderContent\Frontend\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\LazyRenderContent\Frontend\Subscriber::add_hashes_when_allowed
 *
 * @group PerformanceHints
 */
class Test_AddHashesWhenAllowed extends TestCase {
	private $filter;

	public static function set_up_before_class() {
		parent::set_up_before_class();

		// Install in set_up_before_class because of exists().
		self::installLrcTable();
	}

	public static function tear_down_after_class() {
		self::uninstallLrcTable();

		parent::tear_down_after_class();
	}

	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'add_hashes_when_allowed', 16 );
	}

	public function tear_down() {
		$this->restoreWpHook( 'lionboost_buffer' );
		remove_filter( 'lionboost_lrc_optimization', '__return_false' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->filter = $config['filter'];

		add_filter( 'lionboost_lrc_optimization', [ $this, 'returnFilter' ] );

		self::addLrc( $config['row'] );

		add_filter( 'lionboost_lrc_optimization', '__return_true' );

		$this->assertSame(
			$expected['html'],
			apply_filters( 'lionboost_buffer', $config['html'] )
		);
	}

	public function returnFilter() {
		return $this->filter;
	}
}
