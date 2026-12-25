<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\Minify\JS\Combine;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Dependencies\Minify;
use Mockery;
use LionBoost\Engine\Optimization\AssetsLocalCache;
use LionBoost\Engine\Optimization\DeferJS\DeferJS;
use LionBoost\Engine\Optimization\DynamicLists\DynamicLists;
use LionBoost\Engine\Optimization\Minify\JS\Combine;
use LionBoost\Tests\Unit\inc\Engine\Optimization\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\Minify\JS\Combine::optimize
 *
 * @group  Optimize
 * @group  CombineJS
 * @group  MinifyJS
 * @group  Minify
 */
class Test_Optimize extends TestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/Minify/JS/Combine/combine.php';
	private   $minify;
	private   $defer_js;

	private   $dynamic_lists;

	public function setUp(): void {
		parent::setUp();
		Functions\when( 'wp_get_script_tag' )->alias( static function ( $attributes ) {
			return sprintf( '<script src="%s" data-minify="%s"></script>', $attributes['src'], $attributes['data-minify'] );
		} );
		Functions\when( 'lionboost_local_url' )->justReturn( true );
		Functions\when( 'lionboost_local_resource' )->justReturn( true );

		$this->minify = Mockery::mock( Minify\JS::class );
		$this->minify->shouldReceive( 'add' );
		$this->minify->shouldReceive( 'minify' )
					 ->andReturn( 'minified JS' );

		$this->defer_js      = Mockery::mock( DeferJS::class );
		$this->dynamic_lists = Mockery::mock( DynamicLists::class );

		Functions\stubEscapeFunctions();
		Functions\when( 'wp_scripts' )->alias( function () {
			$wp_scripts                                 = new \stdClass();
			$jquery                                     = new \stdClass();
			$jquery->src                                = '/wp-includes/js/jquery/jquery.js';
			$wp_scripts->registered                = [];
			$wp_scripts->registered['jquery-core'] = $jquery;
			$wp_scripts->queue                     = [];

			return $wp_scripts;
		} );

		Functions\when( 'site_url' )->alias( function( $path = '') {
			return 'http://example.org/' . ltrim( $path, '/' );
		} );
		Functions\when( 'lionboost_clean_exclude_file' )->alias( function( $file = '' ) {
			return parse_url( $file, PHP_URL_PATH );
		} );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCombineJS( $original, $expected, $config ) {
		Filters\expectApplied( 'lionboost_disable_meta_generator' )
			->atMost()
			->once()
			->andReturn( true );

		$this->options->shouldReceive( 'get' )
			->with( 'minify_js_key', 'lionboost_uniqid' )
			->andReturn( 'lionboost_uniqid' );
		$this->options->shouldReceive( 'get' )
			->with( 'exclude_inline_js', [] )
			->andReturn( [] );
		$this->options->shouldReceive( 'get' )
			->with( 'exclude_js', [] )
			->andReturn( [] );
		$this->defer_js->shouldReceive( 'get_excluded' )
			->andReturn( $config['exclude_defer_js'] );

		Filters\expectApplied( 'lionboost_cdn_hosts' )
			->zeroOrMoreTimes()
			->with( [], [ 'all', 'css_and_js', 'js' ] )
			->andReturn( $config['cdn_host'] );

		Filters\expectApplied( 'lionboost_asset_url' )
			->zeroOrMoreTimes()
			->andReturnUsing( function ( $url ) use ( $config ) {
				return str_replace( $config['cdn_url'], $config['site_url'], $url );
			} );

		Filters\expectApplied( 'lionboost_js_url' )
			->zeroOrMoreTimes()
			->andReturnUsing( function ( $url, $original_url ) use ( $config ) {
				return str_replace( 'http://example.org', $config['cdn_url'], $url );
			} );

		Filters\expectApplied( 'lionboost_excluded_inline_js_content' )
			->andReturn( ['nonce'] );

		$this->dynamic_lists->shouldReceive('get_exclude_js_templates')
				->andReturn($config['exclude_js_templates']);

		$combine = new Combine(
			$this->options,
			$this->minify,
			Mockery::mock( AssetsLocalCache::class ),
			$this->defer_js,
			$this->dynamic_lists
		);

		$this->assertSame(
			$this->format_the_html( $expected['html'] ),
			$this->format_the_html( $combine->optimize( $original ) )
		);

		$this->assertFilesExists( $expected['files'] );
	}
}
