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
 * Test class covering \LionBoost\Engine\Preload\Subscriber::format_preload_url
 *
 * @group  Preload
 */
class Test_FormatPreloadUrl extends TestCase
{
	protected $subscriber;

	protected $options;
	protected $controller;
	protected $query;
	protected $activation;
	protected $mobile_detect;
	protected $clear_cache;
	protected $queue;

	protected function setUp(): void
	{
		parent::setUp();
		$this->options = Mockery::mock(Options_Data::class);
		$this->controller = Mockery::mock(LoadInitialSitemap::class);
		$this->query = $this->createMock(Cache::class);
		$this->activation = Mockery::mock(Activation::class);
		$this->mobile_detect = Mockery::mock(MobileDetect::class);
		$this->clear_cache = Mockery::mock(ClearCache::class);
		$this->queue = Mockery::mock(Queue::class);
		$this->subscriber = new Subscriber($this->options, $this->controller, $this->query, $this->activation, $this->mobile_detect, $this->clear_cache, $this->queue );
	}
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected($config, $expected) {
		$this->assertEquals( $expected, $this->subscriber->format_preload_url( $config['url'] ) );
	}
}
