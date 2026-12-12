<?php

namespace LionBoost\Tests\Integration\inc\Engine\CDN\Subscriber;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::add_preconnect_cdn
 * @uses   \LionBoost\Engine\CDN\CDN::get_cdn_urls
 * @group  CDN
 */
class Test_addPreconnectCdn extends TestCase {
	public function set_up() {
		$this->unregisterAllCallbacksExcept( 'wp_resource_hints', 'add_preconnect_cdn', 10 );

		parent::set_up();

		// Set after parent::set_up() so it stays inside the test transaction and is rolled back.
		set_transient( 'lionboostcdn_status', [ 'subscription_status' => 'running' ] );
	}

	public function tear_down() {
		$this->restoreWpHook( 'wp_resource_hints' );
		delete_transient( 'lionboostcdn_status' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldAddPreconnectCdn($cnames, $expected) {
		$this->cnames = $cnames;

		add_filter( 'pre_get_lionboost_option_cdn', [ $this, 'return_true'] );
		add_filter( 'lionboost_cdn_cnames', [ $this, 'setCnames' ] );

		ob_start();
		wp_resource_hints();

		$this->assertStringContainsString(
			$this->format_the_html( $expected ),
			$this->format_the_html( ob_get_clean() )
		);
	}
}
