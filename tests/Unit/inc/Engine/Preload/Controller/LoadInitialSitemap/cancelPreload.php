<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Controller\LoadInitialSitemap;

use Mockery;
use LionBoost\Engine\Preload\Controller\CrawlHomepage;
use LionBoost\Engine\Preload\Controller\LoadInitialSitemap;
use LionBoost\Engine\Preload\Controller\Queue;
use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Tests\Unit\TestCase;
use WP_Sitemaps;

/**
 * Test class covering \LionBoost\Engine\Preload\Controller\LoadInitialSitemap::cancel_preload
 * @group  Preload
 */
class Test_CancelPreload extends TestCase
{
	protected $queue;
	protected $query;
	protected $controller;
	protected $crawler;

	protected function setUp(): void
	{
		parent::setUp();
		$this->queue = Mockery::mock(Queue::class);
		$this->query = $this->createMock(Cache::class);
		$this->crawler = Mockery::mock(CrawlHomepage::class);
		$this->controller = new LoadInitialSitemap($this->queue, $this->query, $this->crawler);
	}

	public function testShouldDoAsExpected() {
		$this->queue->expects()->cancel_pending_jobs();
		$this->query->expects(self::once())->method('revert_in_progress');
		$this->controller->cancel_preload();
	}
}
