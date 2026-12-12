<?php

namespace LionBoost\Tests\Unit\inc\Engine\Media\Lazyload\CSS\Subscriber;

use Brain\Monkey\Filters;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\CSS\Subscriber::exclude_lionboost_lazyload_excluded_src
 */
class TestExcludeLionBoostLazyloadExcludedSrc extends TestCase {
	use SubscriberTrait;

	public function set_up() {
		parent::set_up();
		$this->init_subscriber();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		Filters\expectApplied('lionboost_lazyload_excluded_src')->with([])->andReturn($config['excluded_src']);

		$this->assertSame($expected, $this->subscriber->exclude_lionboost_lazyload_excluded_src($config['excluded'], $config['urls']));
	}
}
