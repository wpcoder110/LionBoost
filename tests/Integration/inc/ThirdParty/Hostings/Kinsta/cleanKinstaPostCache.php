<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Kinsta;

use Mockery;
use LionBoost\Tests\Fixtures\Kinsta\Cache_Purge;
use LionBoost\Tests\Fixtures\Kinsta\Kinsta_Cache;
use WP_Post;
use LionBoost\Tests\Integration\IsolateHookTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Kinsta::clean_kinsta_post_cache
 *
 * @group  Kinsta
 * @group  ThirdParty
 */
class Test_CleanKinstaPostCache extends TestCase
{
	use IsolateHookTrait;

	protected $cache;
	protected $cache_purge;

	public function setUp(): void
	{
		parent::setUp();
		$this->cache_purge = Mockery::mock(Cache_Purge::class);
		$this->cache = new Kinsta_Cache();
		$this->cache->kinsta_cache_purge = $this->cache_purge;
		$GLOBALS['kinsta_cache'] = $this->cache;
		$this->unregisterAllCallbacksExcept('after_lionboost_clean_post', 'clean_kinsta_post_cache');
	}

	public function tearDown(): void
	{
		$this->restoreWpHook('after_lionboost_clean_post');
		unset($GLOBALS['kinsta_cache']);
		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected($config, $expected)
	{
		$this->cache_purge->expects()->initiate_purge($expected['id'], $expected['type']);
		$post = new WP_Post($config['post']);
		do_action('after_lionboost_clean_post', $post, [], 'lang');
	}
}
