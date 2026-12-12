<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DeferJS\DeferJS;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DeferJS\DeferJS;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\DeferJS::add_option
 *
 * @group  DeferJS
 */
class Test_AddOption extends TestCase{
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $input, $expected ){
		$options  = isset( $input['options'] )  ? $input['options']  : [];
		$defer_js = new DeferJS( Mockery::mock( Options_Data::class ), Mockery::mock( DataManager::class ) );

		$this->assertSame(
			$expected,
			$defer_js->add_option( $options )
		);
	}
}
