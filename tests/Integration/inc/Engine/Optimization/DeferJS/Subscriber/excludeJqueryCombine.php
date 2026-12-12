<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DeferJS\Subscriber;

use LionBoost\Tests\Integration\ContentTrait;
use LionBoost\Tests\Integration\DynamicListsTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\Subscriber::exclude_jquery_combine
 *
 * @group DeferJS
 */
class Test_ExcludeJqueryCombine extends TestCase {
	use ContentTrait, DynamicListsTrait;

	private $defer_js;
	private $combine_js;

	public function set_up() {
		parent::set_up();

		// Disable ATF optimization to prevent DB request (unrelated to the test).
		add_filter( 'lionboost_above_the_fold_optimization', '__return_false' );

		// Prevent remote HTTP calls from the LionBoostCDN subscription check.
		set_transient( 'lionboostcdn_status', [ 'subscription_status' => 'cancelled', 'cdn_url' => '' ], MINUTE_IN_SECONDS );

		// Don't trigger modules that depend on the current_screen hook.
		$this->unregisterAllCallbacks( 'current_screen' );

		set_current_screen( 'front' );
		$this->setup_lists();

		self::installPreloadCacheTable();
		self::installAtfTable();
		self::installLrcTable();
		self::installPreloadFontsTable();
		self::installPreconnectExternalDomainsTable();
	}

	public function tear_down() {
		self::uninstallAtfTable();
		self::uninstallLrcTable();
		self::uninstallPreloadFontsTable();
		self::uninstallPreconnectDomainsTable();
		self::uninstallPreloadCacheTable();

		// Re-enable ATF optimization.
		remove_filter( 'lionboost_above_the_fold_optimization', '__return_false' );

		remove_filter( 'pre_get_lionboost_option_defer_all_js', [ $this, 'set_defer_js' ] );
		remove_filter( 'pre_get_lionboost_option_minify_concatenate_js', [ $this, 'set_minify_concatenate_js' ] );
		delete_post_meta( 100, '_lionboost_exclude_defer_all_js' );
		$this->teardown_lists();
		delete_transient( 'lionboostcdn_status' );

		$this->restoreWpHook( 'current_screen' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $excluded, $expected ) {
		$this->donotlionboostoptimize = $config['donotlionboostoptimize'];
		$this->defer_js            = $config['options']['defer_all_js'];
		$this->combine_js          = $config['options']['minify_concatenate_js'];

		$this->goToContentType(
			[
				'type'      => 'is_post',
				'post_data' => [
					'import_id' => 100,
				],
			]
		);

		add_filter( 'pre_get_lionboost_option_defer_all_js', [ $this, 'set_defer_js' ] );
		add_filter( 'pre_get_lionboost_option_minify_concatenate_js', [ $this, 'set_minify_concatenate_js' ] );

		if ( $config['post_meta'] ) {
			add_post_meta( 100, '_lionboost_exclude_defer_all_js', 1, true );
		}

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_exclude_js', $excluded )
		);
	}

	public function set_defer_js() {
		return $this->defer_js;
	}

	public function set_minify_concatenate_js() {
		return $this->combine_js;
	}
}
