<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\AdvancedCache;

use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\AdvancedCache::get_advanced_cache_content
 * @uses   ::is_lionboost_generate_caching_mobile_files
 * @uses   ::lionboost_get_constant
 * @uses   ::lionboost_direct_filesystem
 * @uses   ::get_lionboost_option
 *
 * @group  AdvancedCache
 */
class Test_GetAdvancedCacheContent extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Cache/AdvancedCache/getAdvancedCacheContent.php';

	// Saves and restores original settings.
	protected static $use_settings_trait = false;

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpectedContent( $settings, $expected ) {
		$this->mergeExistingSettingsAndUpdate( $settings );

		// Run it.
		$advanced_cache = new AdvancedCache(
			$this->filesystem->getUrl( $this->config['vfs_dir'] ),
			$this->filesystem
		);

		$this->assertSame( $expected, $advanced_cache->get_advanced_cache_content() );
	}
}
