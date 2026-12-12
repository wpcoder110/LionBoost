<?php

namespace LionBoost\Tests\Integration\inc\Engine\Preload\Subscriber;

use LionBoost\Tests\Integration\AdminTestCase;
use LionBoost\Tests\Integration\ASTrait;

/**
 * Test class covering \LionBoost\Engine\Preload\Subscriber::maybe_load_initial_sitemap
 *
 * @group Preload
 */
class Test_LoadInitialSitemap extends AdminTestCase {
	use ASTrait;

	protected $sitemaps;

	public function set_up() {
		parent::set_up();

		// Install the preload cache table.
		self::installPreloadCacheTable();

		add_filter( 'lionboost_sitemap_preload_list', [ $this, 'return_sitemaps' ] );
	}

	public function tear_down() {
		// Uninstall the preload cache table.
		self::uninstallPreloadCacheTable();

		remove_filter( 'lionboost_sitemap_preload_list', [ $this, 'return_sitemaps' ] );

		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->sitemaps = $config['return_sitemaps'];

		do_action( 'update_option_lionboost_settings', $config['old_values'], $config['values'] );

		foreach ( $expected['sitemaps'] as $sitemap ) {
			$this->assertEquals(
				$expected['exist'],
				self::taskExist( 'lionboost_preload_job_parse_sitemap', [ $sitemap ] )
			);
		}
	}

	public function return_sitemaps() {
		return $this->sitemaps;
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'loadInitialSitemap' );
	}
}
