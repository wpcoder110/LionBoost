<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Database\Queries\Cache;

use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Tests\Unit\TestCase;
use Brain\Monkey\Functions;

class Test_UpdateLastAccess extends TestCase
{
	protected $query;

	protected function setUp(): void
	{
		parent::setUp();
		$this->query = $this->createPartialMock(Cache::class, ['update_item', 'query']);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected($config, $expected) {
		Functions\when('current_time')->justReturn($config['now']);
		$this->query->expects(self::once())->method('update_item')->with($expected['id'], $expected['data']);
		$this->query->update_last_access($config['id']);
	}
}
