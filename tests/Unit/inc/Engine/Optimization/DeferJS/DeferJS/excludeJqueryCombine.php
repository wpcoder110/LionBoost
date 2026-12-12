<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DeferJS\DeferJS;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DeferJS\DeferJS;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\DeferJS::exclude_jquery_combine
 *
 * @group  DeferJS
 */
class Test_ExcludeJqueryCombine extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $excluded, $expected ) {
		$this->donotlionboostoptimize = $config['donotlionboostoptimize'];

		$options  = Mockery::mock( Options_Data::class );
		$defer_js = new DeferJS( $options, Mockery::mock( DataManager::class ) );

		$options->shouldReceive( 'get' )
			->atMost()
			->once()
			->with( 'defer_all_js', 0 )
			->andReturn( $config['options']['defer_all_js'] );

		Functions\when( 'is_lionboost_post_excluded_option' )
			->justReturn( $config['post_meta'] );

		$options->shouldReceive( 'get' )
			->atMost()
			->once()
			->with( 'minify_concatenate_js', 0 )
			->andReturn( $config['options']['minify_concatenate_js'] );

		$this->assertSame(
			$expected,
			$defer_js->exclude_jquery_combine( $excluded )
		);
	}
}
