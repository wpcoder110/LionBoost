<?php

namespace LionBoost\Tests\Integration\inc\Engine\CDN\Subscriber;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::rewrite_css_properties
 * @uses   \LionBoost\Engine\CDN\CDN::rewrite_css_properties
 * @uses   \LionBoost\Admin\Options_Data::get
 * @group  CDN
 */
class Test_RewriteCssProperties extends TestCase {
	public function set_up() {
		parent::set_up();

		// An active subscription keeps the CDN from being forced off by the licence check.
		set_transient( 'lionboostcdn_status', [ 'subscription_status' => 'running' ] );

		$this->cnames = [
			'cdn.example.org',
		];
		$this->cdn_zone = [
			'all'
		];

		add_filter( 'pre_get_lionboost_option_cdn', [ $this, 'return_true' ] );
		add_filter( 'pre_get_lionboost_option_cdn_cnames', [ $this, 'setCnames' ] );
		add_filter( 'pre_get_lionboost_option_cdn_zone', [ $this, 'setCDNZone' ] );
	}

	public function tear_down() {
		remove_filter( 'do_lionboost_cdn_css_properties', [ $this, 'return_false' ] );
		delete_transient( 'lionboostcdn_status' );

		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldRewriteCSSProperties( $original, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_css_content', $original )
		);

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_usedcss_content', $original )
		);
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnOriginalWhenFilterIsFalse( $original ) {
		add_filter( 'do_lionboost_cdn_css_properties', [ $this, 'return_false' ] );

		$this->assertSame(
			$original,
			apply_filters( 'lionboost_css_content', $original )
		);

		$this->assertSame(
			$original,
			apply_filters( 'lionboost_usedcss_content', $original )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'rewriteCssProperties' );
	}
}
