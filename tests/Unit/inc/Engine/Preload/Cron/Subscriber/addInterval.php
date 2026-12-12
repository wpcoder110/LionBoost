<?php

namespace LionBoost\Tests\Unit\inc\Engine\Preload\Cron\Subscriber;

use Brain\Monkey\Filters;
use Mockery;
use LionBoost\Engine\Preload\Admin\Settings;
use LionBoost\Engine\Preload\Controller\PreloadUrl;
use LionBoost\Engine\Preload\Cron\Subscriber;
use LionBoost\Engine\Preload\Database\Queries\Cache;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Preload\Cron\Subscriber::add_interval
 *
 * @group Cron
 * @group Preload
 */
class TestAddInterval extends TestCase {
	private $subscriber;
	private $query;
	private $settings;
	private $controller;

	protected function setUp(): void {
		parent::setUp();

		$this->query      = $this->createMock( Cache::class );
		$this->settings   = Mockery::mock( Settings::class );
		$this->controller = Mockery::mock( PreloadUrl::class );
		$this->subscriber = new Subscriber( $this->settings, $this->query, $this->controller );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config, $expected ) {
		$this->stubTranslationFunctions();

		$this->settings->expects()->is_enabled()->andReturn( $config['is_enabled'] );

		$this->assertSame(
			$expected,
			$this->subscriber->add_interval( $config['schedules'] )
		);
	}

	public function configureInterval( $config ) {
		if( ! $config['is_enabled'] ) {
			return;
		}

		Filters\expectApplied( 'lionboost_preload_pending_jobs_cron_interval' )
			->andReturn( $config['filtered_interval'] );
	}
}
