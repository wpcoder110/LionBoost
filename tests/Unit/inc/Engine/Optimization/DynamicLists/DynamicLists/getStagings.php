<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DynamicLists\DynamicLists;

use Mockery;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists::get_stagings
 *
 * @group  DynamicLists
 */
class Test_GetStagings extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$data_manager  = Mockery::mock( DataManager::class );
		$data_manager->shouldReceive( 'get_lists' )
			->andReturn( $config['lists'] );
		$providers = [
			'defaultlists' =>
				(object) [
					'data_manager' => $data_manager,
				],
		];
		$dynamic_lists = new DynamicLists( $providers, '', Mockery::mock( Beacon::class ) );

		$this->assertSame(
			$expected['lists']->staging_domains,
			$dynamic_lists->get_stagings()
		);
	}
}
