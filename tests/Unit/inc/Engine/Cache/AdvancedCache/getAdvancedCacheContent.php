<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\AdvancedCache;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\AdvancedCache::get_advanced_cache_content
 * @uses   ::is_lionboost_generate_caching_mobile_files
 * @uses   ::lionboost_get_constant
 *
 * @group  AdvancedCache
 */
class Test_GetAdvancedCacheContent extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Cache/AdvancedCache/getAdvancedCacheContent.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpectedContent( $settings, $expected, $is_lionboost_generate_caching_mobile_files ) {
		Functions\expect( 'is_lionboost_generate_caching_mobile_files' )
			->once()
			->andReturn( $is_lionboost_generate_caching_mobile_files );

		Filters\expectApplied( 'lionboost_advanced_cache_file' )
			->once()
			->with( $expected )
			->andReturnFirstArg();

		// Run it.
		$advanced_cache = new AdvancedCache(
			$this->filesystem->getUrl( $this->config['vfs_dir'] ),
			$this->filesystem
		);

		$this->assertSame( $expected, $advanced_cache->get_advanced_cache_content() );
	}
}
