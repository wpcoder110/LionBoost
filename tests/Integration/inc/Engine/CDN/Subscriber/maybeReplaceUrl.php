<?php

namespace LionBoost\Tests\Integration\inc\Engine\CDN\Subscriber;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::maybe_replace_url
 * @uses   \LionBoost\Engine\CDN\CDN::get_cdn_urls
 * @group  CDN
 */
class Test_MaybeReplaceUrl extends TestCase {

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldMaybeReplaceURL( $config, $expected ) {
		$this->cnames   = $config['cdn_urls'];
		$this->home_url = $config['site_url'];

		add_filter( 'pre_get_lionboost_option_cdn', [ $this, 'return_true'] );
		add_filter( 'lionboost_cdn_cnames', [ $this, 'setCnames' ] );
		add_filter( 'home_url', [ $this, 'setHomeURL' ] );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_asset_url', $config['original'], $config['zones'] )
		);
	}
}
