<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Controller\ClearCache;

use LionBoost\Engine\Preload\Controller\ClearCache;
use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Preload\Controller\ClearCache::full_clean
 * @group Preload
 */
class Test_FullClean extends TestCase
{
	protected $query;
	protected $controller;

	protected function setUp(): void
	{
		parent::setUp();
		$this->query = $this->createMock(Cache::class);
		$this->controller = new ClearCache($this->query);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected($config, $expected) {

		$this->query->expects(self::once())->method('set_all_to_pending');

		$this->controller->full_clean();
	}
}
