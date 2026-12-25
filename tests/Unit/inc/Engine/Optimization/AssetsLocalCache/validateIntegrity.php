<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\AssetsLocalCache;

use Brain\Monkey\Functions;
use LionBoost\Engine\Optimization\AssetsLocalCache;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\AssetsLocalCache::validate_integrity
 * @group  Optimize
 * @group  AssetsLocalCache
 */
class Test_ValidateIntegrity extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Optimization/AssetsLocalCache/validateIntegrity.php';

	public function setUp() : void {
		parent::setUp();
		Functions\when( 'lionboost_local_url' )->justReturn( true );
		Functions\when( 'lionboost_local_resource' )->justReturn( true );

		$this->stubWpParseUrl();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDoexpected( $config, $expected ) {
		$asset = $config['asset'];
		$file_contents = isset( $config['file_contents'] ) ? $config['file_contents'] : null;

		if ( ! is_null( $file_contents ) ){
			Functions\expect( 'lionboost_safe_http_get' )
				->once()
				->with( $asset['url'], [ 'redirection' => 0 ] );

			Functions\expect( 'wp_remote_retrieve_response_code' )
				->once()
				->andReturn( $config['response_code'] ?? 200 );

			Functions\expect( 'wp_remote_retrieve_body' )
				->atMost()
				->once()
				->andReturn( $file_contents );
		}

		$local_cache = new AssetsLocalCache( $this->filesystem->getUrl( 'wp-content/cache/min/' ), $this->filesystem );

		$this->assertSame( $expected, $local_cache->validate_integrity( $asset ) );
	}
}
