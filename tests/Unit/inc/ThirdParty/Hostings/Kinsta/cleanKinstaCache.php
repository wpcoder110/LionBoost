<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Kinsta;

use Mockery;
use LionBoost\Tests\Fixtures\Kinsta\Cache_Purge;
use LionBoost\Tests\Fixtures\Kinsta\Kinsta_Cache;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Kinsta;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Kinsta::clean_kinsta_cache
 *
 * @group  Kinsta
 * @group  ThirdParty
 */
class Test_CleanKinstaCache extends TestCase
{
	protected $subscriber;
	protected $cache;
	protected $cache_purge;

	protected function setUp(): void
	{
		parent::setUp();
		$this->cache_purge = Mockery::mock(Cache_Purge::class);
		$this->cache = new Kinsta_Cache();
		$this->cache->kinsta_cache_purge = $this->cache_purge;
		$GLOBALS['kinsta_cache'] = $this->cache;
		$this->subscriber = new Kinsta();
	}

	protected function tearDown(): void
	{
		unset($GLOBALS['kinsta_cache']);
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {
		if(! $config['has_cache']) {
			unset($this->cache->kinsta_cache_purge);
		}
		if($expected) {
			$this->cache_purge->expects()->purge_complete_caches();
		} else {
			$this->cache_purge->shouldReceive('purge_complete_caches')->never();
		}
		$this->subscriber->clean_kinsta_cache();
	}
}
