<?php

namespace LionBoost\Tests\Integration\inc\Engine\Preload\Frontend\Subscriber;

use WP_Error;
use LionBoost\Tests\Integration\AdminTestCase;
use LionBoost\Tests\Integration\ASTrait;

/**
 * Test class covering \LionBoost\Engine\Preload\Frontend\Subscriber::preload_url
 *
 * @group Preload
 */
class Test_PreloadUrl extends AdminTestCase {
	use ASTrait;

	protected $mobile_cache;

	protected $config;

	public function set_up() {
		parent::set_up();

		self::installPreloadCacheTable();

		add_filter('pre_get_lionboost_option_do_caching_mobile_files', [$this, 'mobile_cache']);
	}

	public function tear_down() {
		self::uninstallPreloadCacheTable();

		remove_filter('pre_get_lionboost_option_do_caching_mobile_files', [$this, 'mobile_cache']);

		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnAsExpected($config, $expected) {

		$this->config = $config;
		// One response answers both the desktop and the mobile preload requests.
		$this->config['http'] = [ user_trailingslashit( $config['url'] ) => $this->preload_response() ];

		$this->mobile_cache = $config['mobile_cache'];


		self::addCache($config['existing_job']);

		do_action('lionboost_preload_job_preload_url', $config['url']);

		$this->assertTrue(self::cacheFound($expected));
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'preloadUrl' );
	}

	public function mobile_cache() {
		return $this->mobile_cache;
	}

	/**
	 * Builds the preload response from the data set.
	 *
	 * @return array|WP_Error
	 */
	private function preload_response() {
		if ( ! empty( $this->config['process_generate']['is_wp_error'] ) ) {
			return new WP_Error( 'error', 'error_data' );
		} else {
			$message = $this->config['process_generate']['response'];
			return [ 'body' => $message, 'response' => ['code' => 200 ]];
		}
	}
}
