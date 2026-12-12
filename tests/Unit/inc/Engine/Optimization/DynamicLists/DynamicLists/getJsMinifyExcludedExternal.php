<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DynamicLists\DynamicLists;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists::get_js_minify_excluded_external
 *
 * @group  DynamicLists
 */
class Test_GetJsMinifyExcludedExternal extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $list, $expected ) {
		$data_manager  = Mockery::mock( DataManager::class );
		$providers = [
			'defaultlists' =>
				(object) [
					'data_manager' => $data_manager,
				],
		];
		$dynamic_lists = new DynamicLists( $providers, '', Mockery::mock( Beacon::class ) );

		$data_manager->shouldReceive( 'get_lists' )
			->andReturn( $list );

		$this->assertSame(
			$expected,
			$dynamic_lists->get_js_minify_excluded_external()
		);
	}
}
