<?php

namespace LionBoost\Tests\Integration\inc\Addon\Cloudflare\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering LionBoost\Addon\Cloudflare\Subscriber::protocol_rewrite
 *
 * @group Cloudflare
 */
class TestProtocolRewrite extends TestCase {
	// Not needed here: the settings trait's set_up() write to lionboost_settings triggers the
	// Cloudflare Subscriber's own real zone lookup before this test gets a chance to mock it.
	protected static $use_settings_trait = false;

	private $cf_option;
	private $cf_rewrite;
	private $filter;

	public function set_up() {
		parent::set_up();

		$this->setup_http();

		add_filter( 'lionboost_disable_meta_generator', '__return_true' );


		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'protocol_rewrite', PHP_INT_MAX );
	}

	public function tear_down() {
		remove_filter( 'lionboost_disable_meta_generator', '__return_true' );
		remove_filter( 'pre_get_lionboost_option_do_cloudflare', [ $this, 'set_cloudflare'] );
		remove_filter( 'pre_get_lionboost_option_cloudflare_protocol_rewrite', [ $this, 'set_rewrite'] );
		remove_filter( 'do_lionboost_protocol_rewrite', [ $this, 'set_filter'] );

		$this->restoreWpHook( 'lionboost_buffer' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $value, $expected ) {
		$this->cf_option = $config['cloudflare'];
		$this->cf_rewrite = $config['rewrite'];
		$this->filter = $config['filter'];

		add_filter( 'pre_get_lionboost_option_do_cloudflare', [ $this, 'set_cloudflare'] );
		add_filter( 'pre_get_lionboost_option_cloudflare_protocol_rewrite', [ $this, 'set_rewrite'] );
		add_filter( 'do_lionboost_protocol_rewrite', [ $this, 'set_filter'] );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_buffer', $value )
		);
	}

	public function set_cloudflare() {
		return $this->cf_option;
	}

	public function set_rewrite() {
		return $this->cf_rewrite;
	}

	public function set_filter() {
		return $this->filter;
	}
}
