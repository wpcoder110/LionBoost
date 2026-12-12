<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Mockery;
use Brain\Monkey\Filters;
use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_generate_advanced_cache_file
 * @uses   LionBoost\Engine\Cache\AdvancedCache::get_advanced_cache_content
 * @uses   ::lionboost_put_content
 * @uses   ::lionboost_get_constant
 *
 * @group  AdvancedCache
 * @group  Functions
 * @group  Files
 */
class Test_LionBoostGenerateAdvancedCacheFile extends FilesystemTestCase {
	protected $path_to_test_data   = '/inc/functions/lionboostGenerateAdvancedCacheFile.php';
	private   $advanced_cache_file = 'vfs://public/wp-content/advanced-cache.php';
	private $container;
	private $advanced_cache;

	public function setUp(): void {
		parent::setUp();

		$this->container      = Mockery::mock( 'container' );
		$this->advanced_cache = Mockery::mock( AdvancedCache::class );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldGenerateAdvancedCacheFile( $settings, $expected_content, $when_file_not_exist = false ) {
		if ( $when_file_not_exist ) {
			$this->filesystem->delete( $this->advanced_cache_file );
		}

		if ( isset( $settings['filter'] ) ) {
			Filters\expectApplied( 'lionboost_generate_advanced_cache_file' )
				->once()
				->andReturn( $settings['filter'] );
		} else {
			Filters\expectApplied( 'lionboost_container' )
				->andReturn( $this->container );

			$this->container->shouldReceive( 'get' )
				->with( 'advanced_cache' )
				->andReturn( $this->advanced_cache );

			$this->advanced_cache->shouldReceive( 'get_advanced_cache_content' )
				->andReturn( $expected_content );
		}

		// Run it.
		lionboost_generate_advanced_cache_file();

		$this->assertTrue( $this->filesystem->exists( $this->advanced_cache_file ) );

		// Check that the file was generated with the expected content.
		$actual_content = $this->filesystem->get_contents( $this->advanced_cache_file );
		$this->assertSame( $expected_content, $actual_content );
	}
}
