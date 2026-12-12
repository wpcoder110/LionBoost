<?php

namespace LionBoost\Tests\Unit\inc\Engine\Admin\ActionSchedulerSubscriber;

use LionBoost\Engine\Admin\ActionSchedulerSubscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Admin\ActionSchedulerSubscriber::hide_pastdue_status_filter
 * @group  Beacon
 */
class Test_HidePastdueStatusFilter extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldHidePastDue( $input, $expected ) {
		$subscriber = new ActionSchedulerSubscriber();
		$this->assertSame( $expected, $subscriber->hide_pastdue_status_filter( $input ) );
	}

}
