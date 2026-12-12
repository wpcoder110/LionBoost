<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DeferJS\DeferJS;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Optimization\DeferJS\DeferJS;
use LionBoost\Engine\Optimization\DynamicLists\DefaultLists\DataManager;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\DeferJS::exclude_jquery_upgrade
 *
 * @group  DeferJS
 */
class Test_ExcludeJqueryUpgrade extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		$options  = Mockery::mock( Options_Data::class );
		$defer_js = new DeferJS( $options, Mockery::mock( DataManager::class ) );

        Functions\expect( 'get_option' )
            ->once()
            ->with( 'lionboost_settings' )
            ->andReturn( $config['options'] );

        if ( $expected ) {
            Functions\expect( 'update_option' )
                ->once()
                ->with( 'lionboost_settings', $expected );
        } else {
            Functions\expect( 'update_option' )->never();
        }

        $defer_js->exclude_jquery_upgrade();
	}
}
