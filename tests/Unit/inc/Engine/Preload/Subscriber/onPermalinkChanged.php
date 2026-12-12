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

class Test_OnPermalinkChanged extends TestCase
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

	public function testShouldDoAsExpected() {
		$this->options->expects()->get('manual_preload', false)->andReturn(false);
		$this->query->expects(self::once())->method('remove_all');
		$this->queue->expects()->cancel_pending_jobs();
		$this->subscriber->on_permalink_changed();
	}
}
