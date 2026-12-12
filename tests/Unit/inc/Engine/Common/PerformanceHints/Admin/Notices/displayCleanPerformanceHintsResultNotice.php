<?php

namespace LionBoost\Tests\Unit\inc\Engine\Common\PerformanceHints\Admin\Notices;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Engine\Media\AboveTheFold\Factory as ATFFactory;
use LionBoost\Engine\Optimization\LazyRenderContent\Factory;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Engine\Common\Context\ContextInterface;
use LionBoost\Engine\Common\PerformanceHints\Admin\Notices;

/**
 * Test class covering \LionBoost\Engine\Common\PerformanceHints\Admin\Notices::clean_performance_hint_result
 */
class Test_DisplayCleanPerformanceHintsResultNotice extends TestCase {
	private $factories;

	public function setUp(): void {
		parent::setUp();

		$atf_factory = $this->createMock(ATFFactory::class);
		$lrc_factory = $this->createMock(Factory::class);
		$this->factories   = [
			$atf_factory,
			$lrc_factory
		];

		$this->stubTranslationFunctions();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		$notices = new Notices( $config['factories'] ? $this->factories : [] );

		Functions\expect( 'current_user_can' )
			->once()
			->with( 'lionboost_manage_options' )
			->andReturn( $config['capability'] );

		Functions\when('get_transient')->alias(function ($name) use ($config) {
			return $config['transient'];
		});

		if ( $expected ) {
			Functions\expect( 'lionboost_notice_html' )
				->once();
			Functions\expect('delete_transient')->with('lionboost_performance_hints_clear_message');
		} else {
			Functions\expect( 'lionboost_notice_html' )->never();
		}

		$notices->clean_performance_hint_result();
	}
}
