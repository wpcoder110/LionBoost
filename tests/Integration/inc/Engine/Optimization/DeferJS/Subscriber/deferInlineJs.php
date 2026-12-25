<?php

namespace LionBoost\Tests\Integration\inc\Engine\Optimization\DeferJS\Subscriber;

use LionBoost\Tests\Integration\ContentTrait;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DeferJS\Subscriber::defer_inline_js
 *
 * @group DeferJSInline
 */
class Test_DeferInlineJs extends TestCase {
	use ContentTrait;

	private $defer_js;
	private $exclude_defer_js;
	private $lionboost_defer_inline_exclusions_filter;

	public function set_up() {
		parent::set_up();

		// Disable ATF optimization to prevent DB request (unrelated to the test).
		add_filter( 'lionboost_above_the_fold_optimization', '__return_false' );

		// Prevent remote HTTP calls from the LionBoostCDN subscription check.
		set_transient( 'lionboostcdn_status', [ 'subscription_status' => 'cancelled', 'cdn_url' => '' ], MINUTE_IN_SECONDS );

		// Don't trigger modules that depend on the current_screen hook.
		$this->unregisterAllCallbacks( 'current_screen' );

		set_current_screen( 'front' );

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

		remove_filter( 'lionboost_defer_inline_exclusions', [ $this, 'add_defer_inline_exclusion' ] );
		remove_filter( 'pre_get_lionboost_option_defer_all_js', [ $this, 'set_defer_js' ] );
		remove_filter( 'pre_get_lionboost_option_exclude_defer_js', [ $this, 'set_exclude_defer_js' ] );
		delete_post_meta( 100, '_lionboost_exclude_defer_all_js' );
		delete_transient( 'lionboost_dynamic_lists' );
		delete_transient( 'lionboostcdn_status' );

		$this->restoreWpHook( 'current_screen' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $html, $expected ) {
		$this->donotlionboostoptimize = $config['donotlionboostoptimize'];
		$this->defer_js            = $config['options']['defer_all_js'];
		$this->exclude_defer_js    = $config['options']['exclude_defer_js'];


		if ( isset( $config['lionboost_defer_inline_exclusions_filter'] ) ) {
			$this->lionboost_defer_inline_exclusions_filter = $config['lionboost_defer_inline_exclusions_filter'];

			add_filter( 'lionboost_defer_inline_exclusions', [ $this, 'add_defer_inline_exclusion' ] );
		}

		$this->goToContentType(
			[
				'type'      => 'is_post',
				'post_data' => [
					'import_id' => 100,
				],
			]
		);

		add_filter( 'pre_get_lionboost_option_defer_all_js', [ $this, 'set_defer_js' ] );
		add_filter( 'pre_get_lionboost_option_exclude_defer_js', [ $this, 'set_exclude_defer_js' ] );

		set_transient( 'lionboost_dynamic_lists', $config['exclusions'], HOUR_IN_SECONDS );

		if ( $config['post_meta'] ) {
			add_post_meta( 100, '_lionboost_exclude_defer_all_js', 1, true );
		}

		$this->assertSame(
			$this->format_the_html( $expected ),
			$this->format_the_html( apply_filters( 'lionboost_buffer', $html ) )
		);
	}

	public function set_defer_js() {
		return $this->defer_js;
	}

	public function set_exclude_defer_js() {
		return $this->exclude_defer_js;
	}

	public function add_defer_inline_exclusion( $exclusions ) {
		return $this->lionboost_defer_inline_exclusions_filter;
	}
}
