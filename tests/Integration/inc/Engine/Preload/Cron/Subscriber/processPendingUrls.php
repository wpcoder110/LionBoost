<?php

namespace LionBoost\Tests\Integration\inc\Engine\Preload\Cron\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Preload\Cron\Subscriber::process_pending_urls
 *
 * @group Preload
 */
class Test_ProcessPendingUrls extends TestCase {
	protected $config;

	public function set_up() {
		parent::set_up();

		self::installPreloadCacheTable();

		add_filter('pre_get_lionboost_option_manual_preload', [$this, 'manual_preload']);
		add_filter('lionboost_preload_outdated', [$this, 'lionboost_preload_outdated']);
		add_filter('lionboost_preload_cache_pending_jobs_cron_rows_count', [$this, 'lionboost_preload_cache_pending_jobs_cron_rows_count']);

	}

	public function tear_down() {
		self::uninstallPreloadCacheTable();

		remove_filter('pre_get_lionboost_option_manual_preload', [$this, 'manual_preload']);
		remove_filter('lionboost_preload_outdated', [$this, 'lionboost_preload_outdated']);
		remove_filter('lionboost_preload_cache_pending_jobs_cron_rows_count', [$this, 'lionboost_preload_cache_pending_jobs_cron_rows_count']);

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoAsExpected( $config, $expected ) {
		$this->config = $config;

		$container = apply_filters( 'lionboost_container', null );
		$queue     = $container->get( 'preload_queue' );

		foreach ( $config['rows'] as $row ) {
			self::addCache( $row );
		}

		foreach ( $config['actions'] as $action ) {
			$queue->add_job_preload_job_preload_url_async( $action );
		}

		do_action( 'lionboost_preload_process_pending' );

		foreach ( $expected['rows'] as $row ) {
			$this->assertTrue(self::cacheFound($row), json_encode($row) . ' not found');
		}

		foreach ( $expected['actions'] as $action ) {
			$this->assertSame($action['exists'], count($queue->search($action['args'])) > 0, json_encode($action));
		}
	}

	public function manual_preload() {
		return $this->config['manual_preload'];
	}

	public function lionboost_preload_outdated() {
		return $this->config['lionboost_preload_outdated'];
	}

	public function lionboost_preload_cache_pending_jobs_cron_rows_count() {
		return $this->config['lionboost_preload_cache_pending_jobs_cron_rows_count'];
	}
}
