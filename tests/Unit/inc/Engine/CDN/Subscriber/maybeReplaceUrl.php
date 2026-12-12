<?php

namespace LionBoost\Tests\Unit\inc\Engine\CDN\Subscriber;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\CDN\CDN;
use LionBoost\Engine\CDN\Subscriber;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\CDN\Subscriber::maybe_replace_url
 * @group  CDN
 */
class Test_MaybeReplaceUrl extends TestCase {
	private $cdn;
	private $options;
	private $subscriber;

	public function setUp() : void {
		parent::setUp();

		Functions\when( 'get_lionboost_parse_url' )->alias( function( $url ) {
			$parsed = parse_url( $url );

			$host     = isset( $parsed['host'] ) ? strtolower( urldecode( $parsed['host'] ) ) : '';
			$path     = isset( $parsed['path'] ) ? urldecode( $parsed['path'] ) : '';
			$scheme   = isset( $parsed['scheme'] ) ? urldecode( $parsed['scheme'] ) : '';
			$query    = isset( $parsed['query'] ) ? urldecode( $parsed['query'] ) : '';
			$fragment = isset( $parsed['fragment'] ) ? urldecode( $parsed['fragment'] ) : '';

			return [
				'host'     => $host,
				'path'     => $path,
				'scheme'   => $scheme,
				'query'    => $query,
				'fragment' => $fragment,
			];
		} );

		$this->cdn        = Mockery::mock( CDN::class );
		$this->options    = Mockery::mock( Options_Data::class );

		$this->subscriber = new Subscriber(
			$this->options,
			$this->cdn
		);
	}

	public function tearDown(): void {
		parent::tearDown();
		$this->donotlionboostoptimize = false;
	}

	public function testShouldReturnOriginalWhenDONOTLIONBOOSTOPTIMIZE() {
		$this->donotlionboostoptimize = true;

		$this->assertSame(
			'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css',
			$this->subscriber->maybe_replace_url( 'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css', [ 'all' ] )
		);
	}

	public function testShouldReturnOriginalWhenCDNDisabled() {

		$this->options->shouldReceive( 'get' )
			->with( 'cdn', 0 )
			->andReturn( false );

		$this->assertSame(
			'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css',
			$this->subscriber->maybe_replace_url( 'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css', [ 'all' ] )
		);
	}

	public function testShouldReturnOriginalWhenCDNDisabledOnPost() {
		$this->options->shouldReceive( 'get' )
			->andReturn( true );

		Functions\when( 'is_lionboost_post_excluded_option' )->justReturn( true );

		$this->assertSame(
			'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css',
			$this->subscriber->maybe_replace_url( 'https://123456.lionboostcdn.me/wordpress/wp-content/plugins/hello-dolly/style.css', [ 'all' ] )
		);
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldMaybeReplaceURL( $config, $expected ) {
		$this->options->shouldReceive( 'get' )
			->andReturn( true );

		Functions\when( 'is_lionboost_post_excluded_option' )->justReturn( false );

		$this->cdn->shouldReceive( 'get_cdn_urls' )
			->zeroOrMoreTimes()
			->andReturn( $config['cdn_urls'] );

			Functions\when( 'lionboost_add_url_protocol' )->alias( function( $url ) {
				if ( strpos( $url, 'http://' ) !== false || strpos( $url, 'https://' ) !== false ) {
					return $url;
				}

				if ( substr( $url, 0, 2 ) === '//' ) {
					return 'http:' . $url;
				}

				return 'http://' . $url;
			} );
		Functions\when( 'site_url' )->justReturn( $config['site_url'] );

		$this->assertSame(
			$expected,
			$this->subscriber->maybe_replace_url( $config['original'], $config['zones'] )
		);
	}
}
