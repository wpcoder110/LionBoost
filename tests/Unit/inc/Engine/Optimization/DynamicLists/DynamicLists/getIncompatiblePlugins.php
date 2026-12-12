<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DynamicLists\DynamicLists;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Optimization\DynamicLists\IncompatiblePluginsLists\DataManager;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists::getIncompatiblePlugins
 *
 * @group  DynamicLists
 */
class Test_GetIncompatiblePlugins extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $list, $expected ) {
		$data_manager  = Mockery::mock( DataManager::class );
		$providers = [
			'incompatible_plugins' =>
				(object) [
					'data_manager' => $data_manager,
				],
		];
		$dynamic_lists = new DynamicLists( $providers, '', Mockery::mock( Beacon::class ) );

		$data_manager->shouldReceive( 'get_plugins_list' )
			->andReturn( $list );

		$this->assertSame(
			$expected,
			$dynamic_lists->get_incompatible_plugins()
		);
	}
}
