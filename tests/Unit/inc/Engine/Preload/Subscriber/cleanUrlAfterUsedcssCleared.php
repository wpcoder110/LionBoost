<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Subscriber;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\Preload\Activation\Activation;
use LionBoost\Engine\Preload\Controller\ClearCache;
use LionBoost\Engine\Preload\Controller\LoadInitialSitemap;
use LionBoost\Engine\Preload\Controller\Queue;
use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Engine\Preload\Subscriber;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\Dependencies\Detection\MobileDetect;

/**
 * Test class covering \LionBoost\Engine\Preload\Subscriber::clean_url_after_usedcss_cleared
 *
 * @group  Preload
 */
class Test_CleanUrlAfterUsedcssCleared extends TestCase
{
	protected $subscriber;
	protected $options;
	protected $clear_cache;

	protected function setUp(): void
	{
		parent::setUp();
		$this->options = Mockery::mock(Options_Data::class);
		$this->clear_cache = Mockery::mock(ClearCache::class);
		$this->subscriber = new Subscriber(
			$this->options,
			Mockery::mock(LoadInitialSitemap::class),
			$this->createMock(Cache::class),
			Mockery::mock(Activation::class),
			Mockery::mock(MobileDetect::class),
			$this->clear_cache,
			Mockery::mock(Queue::class)
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected($config, $expected) {
		$this->options->shouldReceive('get')->with('manual_preload', 0)->andReturn($config['manual_preload']);

		if ($expected['cleaned']) {
			$this->clear_cache->shouldReceive('partial_clean')->once()->with([$config['url']], true);
		} else {
			$this->clear_cache->shouldReceive('partial_clean')->never();
		}

		$this->subscriber->clean_url_after_usedcss_cleared($config['url']);
	}
}
