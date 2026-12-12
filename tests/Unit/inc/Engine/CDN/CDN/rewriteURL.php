<?php

namespace LionBoost\Tests\Unit\inc\Engine\CDN\CDN;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Admin\Options_Data;
use LionBoost\Engine\CDN\CDN;

/**
 * Test class covering \LionBoost\Engine\CDN\CDN::rewrite_url
 * @group  CDN
 */
class Test_RewriteURL extends TestCase {
	private $cdn;
	private $options;

	public function setUp() : void {
		parent::setUp();

		Functions\when( 'home_url' )->justReturn( 'http://example.org' );

		$this->options  = Mockery::mock( Options_Data::class );

		$this->cdn = new CDN( $this->options );
	}
	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldRewriteURLWithCDNURL( $url, $expected ) {
		Functions\when( 'lionboost_add_url_protocol' )->alias( function( $url ) {
			if ( strpos( $url, 'http://' ) !== false || strpos( $url, 'https://' ) !== false ) {
				return $url;
			}

			if ( substr( $url, 0, 2 ) === '//' ) {
				return 'http:' . $url;
			}

			return 'http://' . $url;
		} );
		Functions\when( 'lionboost_remove_url_protocol' )->alias( function( $url ) {
			return str_replace( [ 'http://', 'https://' ], '', $url );
		} );

		$options = [
			'cdn' => [
				'default' => 0,
				'value'   => 1,
			],
			'cdn_cnames' => [
				'default' => [],
				'value' => [
					'https://cdn.example.org',
				],
			],
			'cdn_zone' => [
				'default' => [],
				'value' => [
					'all',
				],
			],
			'cdn_reject_files' => [
				'default' => [],
				'value' => [
					'/wp-content/uploads/post.css',
				],
			],
			'cdn_type' => [
				'default' => 'lionboostcdn',
				'value' => 'lionboostcdn',
			],
		];

		foreach ( $options as $key => $option ) {
			$this->options->shouldReceive( 'get' )
				->with( $key, $option['default'] )
				->andReturn( $option['value'] );
		}

		$this->assertSame(
			$expected,
			$this->cdn->rewrite_url( $url )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'rewriteUrl' );
	}
}
