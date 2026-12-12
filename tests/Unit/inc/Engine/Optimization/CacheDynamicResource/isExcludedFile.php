<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\CacheDynamicResource;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Engine\Optimization\CacheDynamicResource;
use LionBoost\Tests\Unit\inc\Engine\Optimization\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\CacheDynamicResource::is_excluded_file
 * @group  Optimize
 * @group  CacheDynamicResource
 */
class Test_IsExcludedFile extends TestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/CacheDynamicResource/isExcludedFile.php';

	public function setUp() : void {
		parent::setUp();

		Filters\expectApplied( 'lionboost_cdn_hosts' )
			->atMost()
			->times(1)
			->with( [], [ 'all', 'css_and_js', '' ] )
			->andReturn( [
				'123456.lionboostcdn.me',
				'cdn.example.org/path',
			]
		);

		Functions\when( 'remove_query_arg' )->alias( function( $key, $query ) {
			return str_replace( [ '&ver=5.3', 'ver=5.3' ], '', $query );
		} );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnTrueWhenURLIsExcluded( $url, $expected, $excluded_files = [] ) {
		Filters\expectApplied( 'lionboost_exclude_static_dynamic_resources' )
			->once()
			->with( [] )
			->andReturn( $excluded_files );

		$cache_resource = new CacheDynamicResource(
			$this->options,
			$this->filesystem->getUrl( 'wordpress/wp-content/cache/busting/' ),
			'http://example.org/wp-content/cache/busting/'
		);

		$this->assertSame(
			$expected,
			$cache_resource->is_excluded_file( $url )
		);
	}
}
