<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\TheEventsCalendar;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\TheEventsCalendar;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\TheEventsCalendar::is_activated
 *
 * @group TheEventsCalendar
 * @group ThirdParty
 */
class Test_IsActivated extends TestCase {
	/**
	 * Tests TheEventsCalendar::is_activated() against the presence/absence of TRIBE_EVENTS_FILE.
	 *
	 * @dataProvider configTestData
	 *
	 * @param array $config   Test configuration.
	 * @param bool  $expected Expected return value.
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( null !== $config['tribe_events_file'] ) {
			$this->constants['TRIBE_EVENTS_FILE'] = $config['tribe_events_file'];
		}

		$this->assertSame( $expected, TheEventsCalendar::is_activated() );
	}
}
