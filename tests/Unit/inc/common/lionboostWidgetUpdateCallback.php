<?php

namespace LionBoost\Tests\Unit\inc\common;

use Brain\Monkey\Functions;

/**
 * Test class covering ::lionboost_widget_update_callback
 * @uses   ::lionboost_clean_domain
 *
 * @group  Common
 * @group  Purge
 */
class Test_LionBoostWidgetUpdateCallback extends TestCase {
	protected $path_to_test_data = 'lionboostWidgetUpdateCallback.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldInvokeLionBoostCleanDomainOnWidgetUpdate( $instance ) {
		Functions\expect( 'lionboost_clean_domain' )->once()->andReturnNull();

		$this->assertSame( $instance, lionboost_widget_update_callback( $instance ) );
	}
}
