<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DynamicLists\DynamicLists;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists::clear_schedule_lists_update
 *
 * @group  DynamicLists
 */
class Test_ClearScheduleListsUpdate extends TestCase {
	public function testShouldDoExpect() {
		$providers = [
			'defaultlists' =>
				(object) [
					'data_manager' => Mockery::mock( DataManager::class ),
				],
		];
		$dynamic_lists = new DynamicLists( $providers, '', Mockery::mock( Beacon::class ) );

		Functions\expect( 'wp_clear_scheduled_hook' )
			->with( 'lionboost_update_dynamic_lists' )
			->once();

		$dynamic_lists->clear_schedule_lists_update();
	}
}
