<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Engine\Media\Fonts\Context\OptimizationContext;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Media\Fonts\Context\OptimizationContext;
use LionBoost\Tests\Unit\TestCase;

/**
 * @group HostFontsLocally
 */
class TestIsAllowed extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		$this->donotlionboostoptimize = $config['do_not_optimize'];

		$options = Mockery::mock( Options_Data::class );
		$context = new OptimizationContext( $options );

		Functions\when( 'lionboost_bypass' )->justReturn( $config['bypass'] );

		$options->shouldReceive( 'get' )
			->with( 'host_fonts_locally', 0 )
			->andReturn( $config['option'] );

		$this->assertSame(
			$expected,
			$context->is_allowed( $config )
		);
	}
}
