<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\Lazyload\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\Lazyload\Subscriber::lazyload
 *
 * @uses ::lionboost_get_constant
 *
 * @group Lazyload
 */
class Test_Lazyload extends TestCase {
	private $lazyload;
	private $iframes;

	public function set_up() {
		parent::set_up();

		$this->lazyload = null;
		$this->iframes  = null;

		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'lazyload', 18 );

		// Don't trigger modules that depend on the current_screen hook.
		$this->unregisterAllCallbacks( 'current_screen' );
	}

	public function tear_down() {
		$this->restoreWpHook( 'current_screen' );
		remove_filter( 'pre_get_lionboost_option_lazyload', [ $this, 'setLazyload' ] );
		remove_filter( 'pre_get_lionboost_option_lazyload_iframes', [ $this, 'setIframes' ] );
		remove_filter( 'lionboost_use_native_lazyload_images', [ $this, 'return_false' ] );
		remove_filter( 'lionboost_use_native_lazyload_images', [ $this, 'return_true' ] );

		global $wp_query;
		$wp_query->is_feed    = false;
		$wp_query->is_preview = false;
		$wp_query->is_search  = false;

		$this->restoreWpHook( 'lionboost_buffer' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $html, $expected ) {
		$this->lazyload = $config['options']['lazyload'];
		$this->iframes  = $config['options']['lazyload_iframes'];

		set_current_screen( $config['is_admin'] ? 'settings_page_lionboost' : 'front' );

		global $wp_query;
		$wp_query->is_feed    = $config['is_feed'];
		$wp_query->is_preview = $config['is_preview'];
		$wp_query->is_search  = $config['is_search'];

		//Constants.
		$this->rest_request  = $config['is_rest_request'];
		$this->constants['DONOTLAZYLOAD'] = $config['is_not_lazy_load'];
		$this->donotlionboostoptimize        = $config['is_lionboost_optimize'];

		add_filter( 'pre_get_lionboost_option_lazyload', [ $this, 'setLazyload' ] );
		add_filter( 'pre_get_lionboost_option_lazyload_iframes', [ $this, 'setIframes' ] );

		if ( $config['is_native'] ) {
			add_filter( 'lionboost_use_native_lazyload_images', [ $this, 'return_true' ] );
		} else {
			add_filter( 'lionboost_use_native_lazyload_images', [ $this, 'return_false' ] );
		}

		$this->assertSame(
			$this->format_the_html( $expected ),
			$this->format_the_html( apply_filters( 'lionboost_buffer', $html['original'] ) )
		);
	}

	public function setLazyload() {
		return $this->lazyload;
	}

	public function setIframes() {
		return $this->iframes;
	}
}
