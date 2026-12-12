<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DeferJS\DeferJS;

use Brain\Monkey\Functions;
use Mockery;
use stdClass;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DeferJS\DeferJS;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\DeferJS::defer_inline_js
 *
 * @group  DeferJS
 */
class Test_DeferInlineJs extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $html, $expected ) {
		$this->donotlionboostoptimize = $config['donotlionboostoptimize'];
		$data_manager = Mockery::mock( DataManager::class );

		$data_manager->shouldReceive( 'get_lists' )
				->atMost()
				->twice()
				->andReturn( $config['exclusions_list'] );

        $options  = Mockery::mock( Options_Data::class );
        $defer_js = new DeferJS( $options, $data_manager );

        $options->shouldReceive( 'get' )
            ->atMost()
            ->twice()
            ->with( 'defer_all_js', 0 )
            ->andReturn( $config['options']['defer_all_js'] );

        $options->shouldReceive( 'get' )
            ->atMost()
            ->once()
            ->with( 'exclude_defer_js', [] )
            ->andReturn( $config['options']['exclude_defer_js'] );

        Functions\when( 'is_lionboost_post_excluded_option' )
            ->justReturn( $config['post_meta'] );

        $this->assertSame(
            $this->format_the_html( $expected ),
            $this->format_the_html( $defer_js->defer_inline_js( $html ) )
		);
	}
}
