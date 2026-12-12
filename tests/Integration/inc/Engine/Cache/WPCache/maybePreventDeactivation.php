<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\WPCache;

use LionBoost\Tests\Integration\FilesystemTestCase;
use LionBoost\Engine\Cache\WPCache;

/**
 * Test class covering \LionBoost\Engine\Cache\WPCache::maybe_prevent_deactivation
 *
 * @group  WPCache
 */
class Test_MaybePreventDeactivation extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Cache/WPCache/maybePreventDeactivation.php';

	public function tear_down() {
		parent::tear_down();

		remove_filter( 'lionboost_set_wp_cache_constant', [ $this, 'return_false' ] );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldMaybePreventDeactivation( $config, $expected ) {
		$wp_cache = new WPCache( $this->filesystem );

		if ( ! $config['file_exist'] ) {
			$this->filesystem->delete( 'vfs://public/wp-config.php' );
		}

		if ( isset( $config['set_filter_to_false'] ) && $config['set_filter_to_false'] ) {
			add_filter( 'lionboost_set_wp_cache_constant', [ $this, 'return_false' ] );
		}

		$this->assertSame( $expected, $wp_cache->maybe_prevent_deactivation( [] ) );

	}
}
