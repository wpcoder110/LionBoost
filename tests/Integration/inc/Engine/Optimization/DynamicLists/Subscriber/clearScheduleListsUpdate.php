<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DynamicLists\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DynamicLists\Subscriber::clear_schedule_lists_update
 *
 * @group  DynamicLists
 */
class Test_ClearScheduleListsUpdate extends TestCase {
	public function testShouldDoExpected() {
		wp_schedule_event( time(), WEEK_IN_SECONDS, 'lionboost_update_dynamic_lists' );

		do_action( 'lionboost_deactivation' );

		$this->assertFalse( wp_next_scheduled( 'lionboost_update_dynamic_lists' ) );
	}
}
