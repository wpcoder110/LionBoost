<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::_lionboost_get_cache_dirs
 *
 * @group Files
 * @group vfs
 * @group Clean
 */
class Test__LionBoostGetCacheDirs extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/_lionboostGetCacheDirs.php';
	protected $mock_lionboost_get_constant = false;

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		// Clean out the cached dirs before we run these tests.
		_lionboost_get_cache_dirs( '', '', true );
	}

	protected function tearDown(): void {
		// Reset after each test.
		_lionboost_get_cache_dirs( '', '', true );

		parent::tearDown();
	}

	/**
	 * @dataProvider noncachedTestData
	 */
	public function testShouldGetDirs( $config, $expected ) {
		$url_host   = array_key_exists( 'url_host', $config ) ? $config['url_host'] : '';
		$cache_path = array_key_exists( 'cache_path', $config ) ? $config['cache_path'] : '';
		$hard_reset = array_key_exists( 'hard_reset', $config ) ? $config['hard_reset'] : '';

		if ( empty( $cache_path ) ) {
			$this->expectLionBoostGetConstant();
		} else {
			Functions\expect( 'lionboost_get_constant' )->with( 'LIONBOOST_CACHE_PATH' )->never();
		}

		// Run it.
		$dirs = _lionboost_get_cache_dirs( $url_host, $cache_path, $hard_reset );

		$this->assertSame( $expected, $dirs );
	}

	/**
	 * @dataProvider crawlOnceTestData
	 */
	public function testShouldCrawlFilesystemOnlyOnce( $url ) {
		// Run it once to cache the dirs.
		$this->expectLionBoostGetConstant();
		$expected = _lionboost_get_cache_dirs( $url );

		// Run it again. This time it should return the cached version and not crawl the filesystem.
		Functions\expect( 'lionboost_get_constant' )->with( 'LIONBOOST_CACHE_PATH' )->never();
		$this->assertSame( $expected, _lionboost_get_cache_dirs( $url ) );
	}

	private function expectLionBoostGetConstant() {
		Functions\expect( 'lionboost_get_constant' )
			->once()
			->with( 'LIONBOOST_CACHE_PATH' )
			->andReturn( 'vfs://public/wp-content/cache/lionboost/' );
	}

	public function noncachedTestData() {
		$this->loadConfig();

		return $this->config['test_data']['non_cached'];
	}

	public function crawlOnceTestData() {
		$this->loadConfig();

		return $this->config['test_data']['crawlOnce'];
	}
}
