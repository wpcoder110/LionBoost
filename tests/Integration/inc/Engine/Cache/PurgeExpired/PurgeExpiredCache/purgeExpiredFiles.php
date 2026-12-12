<?php

namespace LionBoost\Tests\Integration\inc\Engine\Cache\PurgeExpired\PurgeExpiredCache;

use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\PurgeExpired\PurgeExpiredCache;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering PurgeExpiredCache::purge_expired_files
 * @uses   ::get_lionboost_i18n_uri
 * @uses   ::lionboost_direct_filesystem
 * @uses   ::get_lionboost_parse_url
 * @uses   \LionBoost\Buffer\Cache::can_generate_caching_files
 * @group  Cache
 * @group  vfs
 */
class Test_PurgeExpiredFiles extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Cache/PurgeExpired/PurgeExpiredCache/purgeExpiredFiles.php';

	public function testShouldReturnNullWhenNoLifespan() {
		Functions\expect( 'get_lionboost_il8n_uri' )->never();
		Functions\expect( 'lionboost_direct_filesystem' )->never();

		$expired_cache_purge = new PurgeExpiredCache( $this->filesystem->getUrl( 'wp-content/cache/lionboost' ) );
		$this->assertNull( $expired_cache_purge->purge_expired_files( 0 ) );
	}

	public function testShouldReturnNullWhenNoURLs() {
		Functions\expect( 'lionboost_direct_filesystem' )->never();

		add_filter( 'lionboost_automatic_cache_purge_urls', '__return_empty_array' );

		$this->setFilesToExpire( $this->original_files );

		$expired_cache_purge = new PurgeExpiredCache( $this->filesystem->getUrl( 'wp-content/cache/lionboost' ) );
		$this->assertNull( $expired_cache_purge->purge_expired_files( 36000 ) );

		// Check that no files were purged, i.e. just to make sure.
		foreach ( $this->original_files as $file ) {
			$this->assertTrue( $this->filesystem->exists( $file ) );
		}

		// Clean up.
		remove_filter( 'lionboost_automatic_cache_purge_urls', '__return_empty_array' );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDeleteCacheFilesOlderThanLifespan( $expirationTime, $lifespan, $expiredFiles, $deletedDirs ) {
		$this->setFilesToExpire( $expiredFiles, $expirationTime );

		// Test the expired files exist before we purge.
		foreach ( $expiredFiles as $file ) {
			$this->assertTrue( $this->filesystem->exists( $file ) );
		}

		// Purge the expired files.
		$expired_cache_purge = new PurgeExpiredCache( $this->filesystem->getUrl( $this->config['vfs_dir'] ) );
		$expired_cache_purge->purge_expired_files( $lifespan );

		$this->assertEquals( 1, did_action( 'lionboost_before_automatic_cache_purge_dir' ) );
		$this->assertEquals( 1, did_action( 'lionboost_after_automatic_cache_purge_dir' ) );
		$this->assertEquals( 1, did_action( 'lionboost_after_automatic_cache_purge' ) );

		// Test the expired files were purged.
		foreach ( $expiredFiles as $file ) {
			$this->assertFalse( $this->filesystem->exists( $file ) );
		}

		// Test the directories were deleted.
		foreach ( $deletedDirs as $dir ) {
			$this->assertFalse( $this->filesystem->exists( $dir ) );
		}

		// Test that non-expired files were not purged.
		foreach ( array_diff( $this->original_files, $expiredFiles ) as $file ) {
			$this->assertTrue( $this->filesystem->exists( $file ) );
		}
	}

	private function setFilesToExpire( $files, $expirationTime = '11 hours ago' ) {
		foreach ( $files as $filepath ) {
			$file = $this->filesystem->getFile( $filepath );
			$file->lastModified( strtotime( $expirationTime ) );
		}
	}
}
