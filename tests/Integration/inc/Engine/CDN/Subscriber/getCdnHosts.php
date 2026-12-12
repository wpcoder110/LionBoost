<?php

namespace LionBoost\Tests\Integration\inc\Engine\CDN\Subscriber;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::get_cdn_hosts
 * @uses   \LionBoost\Engine\CDN\CDN::get_cdn_urls
 * @uses   ::lionboost_add_url_protocol
 * @group  CDN
 */
class Test_GetCdnHosts extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnCdnArray( $config, $expected ) {
		$this->cnames = array_merge( $config['original'], $config['cdn_urls'] );

		add_filter( 'lionboost_cdn_cnames', [ $this, 'setCnames' ] );

		$this->assertSame(
			$expected,
			array_values( apply_filters( 'lionboost_cdn_hosts', $config['original'], $config['zones'] ) )
		);
	}
}
