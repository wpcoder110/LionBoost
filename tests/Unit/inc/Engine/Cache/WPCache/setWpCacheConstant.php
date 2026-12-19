<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\WPCache;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Engine\Cache\WPCache;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering \LionBoost\Engine\Cache\WPCache::set_wp_cache_constant
 * @uses   ::lionboost_valid_key
 *
 * @group WPCache
 * @group vfs
 */
class Test_SetWpCacheConstant extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/Cache/WPCache/setWpCacheConstant.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldAddWpCacheConstant( $config, $expected ) {
		$wp_config = $this->filesystem->getUrl( 'wp-config.php' );
		$this->filesystem->put_contents( $wp_config, $config['original'], 0666 );

		Functions\when( 'current_user_can' )->justReturn( true );
		Filters\expectApplied( 'lionboost_set_wp_cache_constant' )
			->atMost()
			->times( 1 )
			->with( true )
			->andReturn( $config['filter'] );

		$wp_cache = new WPCache( $this->filesystem );

		$wp_cache->set_wp_cache_constant( true );

		$this->assertEquals(
			$expected,
			str_replace( "\r\n", "\n", $this->filesystem->get_contents( $wp_config ) )
		);
	}
}
