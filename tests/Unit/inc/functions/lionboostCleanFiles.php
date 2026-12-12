<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Actions;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_files
 * @uses  ::_lionboost_get_lionboost_cache_path
 * @uses  ::lionboost_get_constant
 * @uses  ::lionboost_rrmdir
 * @uses  ::_lionboost_get_cache_dirs
 * @uses  ::_lionboost_normalize_path
 * @uses  ::_lionboost_is_windows_fs
 *
 * @group Functions
 * @group Files
 * @group vfs
 * @group Clean
 */
class Test_LionBoostCleanFiles extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanFiles.php';

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		// Clean out the cached dirs before we run these tests.
		_lionboost_get_cache_dirs( '', '', true );
	}

	public static function tearDownAfterClass():  void {
		parent::tearDownAfterClass();

		// Clean out the cached dirs before we leave this test class.
		_lionboost_get_cache_dirs( '', '', true );
	}

	protected function tearDown(): void {
		unset( $GLOBALS['debug_fs'] );

		parent::tearDown();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanExpectedFiles( $urls, $config, $expected ) {
		if ( isset( $expected['debug'] ) && $expected['debug'] ) {
			$GLOBALS['debug_fs'] = true;
		}

		foreach ( $config['create'] ?? [] as $file ) {
			$dir = dirname( $file );

			if ( ! $this->filesystem->is_dir( $dir ) ) {
				$this->filesystem->mkdir( $dir );
			}

			$this->filesystem->put_contents( $file, '' );
		}

		Functions\when( 'wp_parse_url' )->alias( 'parse_url' );

		if ( isset( $config['ignored_params'] ) ) {
			Filters\expectApplied( 'lionboost_cache_ignored_parameters' )
				->once()
				->andReturn( $config['ignored_params'] );
		}

		if ( empty( $urls ) ) {
			$this->doBailOutTest();
		} else {
			$this->doCleanFilesTest( $urls, $expected );
		}

		// Run it.
		lionboost_clean_files( $urls );
	}

	private function doBailOutTest() {
		Filters\expectApplied( 'lionboost_url_no_dots' )->never();
		Actions\expectDone( 'before_lionboost_clean_files' )->never();
		Actions\expectDone( 'before_lionboost_clean_file' )->never();
		Functions\expect( 'get_lionboost_parse_url' )->never();
		Actions\expectDone( 'after_lionboost_clean_file' )->never();
		Functions\expect( 'lionboost_rrmdir' )->never();
	}

	private function doCleanFilesTest( $urls, $expected ) {
		Filters\expectApplied( 'lionboost_url_no_dots' )
			->once()
			->with( false )
			->andReturnFirstArg();
		Actions\expectDone( 'before_lionboost_clean_files' )->once()->with( $urls );

		foreach ( $urls as $url ) {
			Actions\expectDone( 'before_lionboost_clean_file' )->once()->with( $url );
			$this->stubGetLionBoostParseUrl( $url );
			Actions\expectDone( 'after_lionboost_clean_file' )->once()->with( $url );
		}

		foreach ( array_keys( $expected['cleaned'] ) as $file ) {
			if ( $this->filesystem->is_dir( $file ) ) {
				Functions\expect( 'lionboost_rrmdir' )
					->once()
					->with( $file, [], $this->filesystem )
					->andReturnNull();
			} else {
				Functions\expect( 'lionboost_rrmdir' )->with( $file )->never();
			}
		}
	}
}
