<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\LazyRenderContent\Context\Context;

use Brain\Monkey\{Filters, Functions};
use LionBoost\Engine\Optimization\LazyRenderContent\Context\Context;
use LionBoost\Tests\Unit\TestCase;

/**
 * @group LRC
 */
class TestIsAllowed extends TestCase {
	private $context;

	public function set_up() {
		parent::set_up();

		$this->context = new Context();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		Filters\expectApplied( 'lionboost_lrc_optimization' )
			->andReturn( $config['filter'] );

		$this->assertSame(
			$expected,
			$this->context->is_allowed()
		);
	}
}
