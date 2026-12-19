<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Kinsta;

use Mockery;
use LionBoost\Tests\Fixtures\Kinsta\Cache_Purge;
use LionBoost\Tests\Fixtures\Kinsta\Kinsta_Cache;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Kinsta;
use Brain\Monkey\Functions;
/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Kinsta::clean_kinsta_cache_home
 *
 * @group  Kinsta
 * @group  ThirdParty
 */
class Test_CleanKinstaCacheHome extends TestCase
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
	public function testShouldReturnAsExpected($config, $expected)
	{
		Functions\expect('get_lionboost_i18n_home_url')->with($config['lang'])->andReturn($config['base_url']);
		Functions\expect('lionboost_safe_http_get')->with($expected['url'], $expected['config']);
		$this->subscriber->clean_kinsta_cache_home($config['root'], $config['lang']);
	}
}
