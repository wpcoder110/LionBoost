<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Tests\Fixtures\DIContainer;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::lionboost_generate_advanced_cache_file
 * @uses \LionBoost\Engine\Cache\AdvancedCache::get_advanced_cache_content
 * @uses   ::is_lionboost_generate_caching_mobile_files
 * @uses ::get_lionboost_option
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

	protected static $use_settings_trait = true;

	private $dicontainer;

	public function set_up() {
		parent::set_up();

		// Set up the container.
		$this->dicontainer = new DIContainer();
		$this->dicontainer->setUp();
	}

	public function tear_down() {
		parent::tear_down();

		$this->dicontainer->tearDown();

		remove_filter( 'lionboost_generate_advanced_cache_file', [ $this, 'return_false' ] );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldGenerateAdvancedCacheFile( $settings, $expected_content, $when_file_not_exist = false ) {
		$this->mergeExistingSettingsAndUpdate( $settings );

		if ( $when_file_not_exist ) {
			$this->filesystem->delete( $this->advanced_cache_file );
		}

		if ( isset( $settings['filter'] ) ) {
			add_filter( 'lionboost_generate_advanced_cache_file', [ $this, 'return_false' ] );
		}

		$this->dicontainer->addAdvancedCache(
			$this->filesystem->getUrl( $this->config['vfs_dir'] ),
			$this->filesystem
		);

		// Run it.
		lionboost_generate_advanced_cache_file();

		$this->assertTrue( $this->filesystem->exists( $this->advanced_cache_file ) );

		// Check that the file was generated with the expected content.
		$actual_content = $this->filesystem->get_contents( $this->advanced_cache_file );
		$this->assertSame( $expected_content, $actual_content );
	}
}
