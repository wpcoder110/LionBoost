<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\TheEventsCalendar;

use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Plugins\TheEventsCalendar;
use Brain\Monkey\Functions;
class Test_ExcludeFromPreloadCalendars extends TestCase
{
	protected $subscriber;

	protected function set_up()
	{
		parent::set_up();
		$this->subscriber = new TheEventsCalendar();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		if($config['exists']) {
			Functions\expect('tribe_get_option')->andReturn($config['slug']);
		}
		$this->assertSame($expected, $this->subscriber->exclude_from_preload_calendars($config['params']));
	}
}
