<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Actions;
use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_domain
 * @uses  ::get_lionboost_i18n_home_url
 * @uses  ::get_lionboost_i18n_to_preserve
 * @uses  ::get_lionboost_i18n_uri
 * @uses  ::get_lionboost_parse_url
 * @uses  ::_lionboost_get_lionboost_cache_path
 * @uses  ::lionboost_get_constant
 * @uses  ::lionboost_rrmdir
 * @uses  ::_lionboost_get_cache_dirs
 * @uses  ::_lionboost_normalize_path
 * @uses  ::_lionboost_is_windows_fs
 *
 * @group Functions
 * @group Files
 * @group Clean
 */
class Test_LionBoostCleanDomain extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanDomain.php';

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		// Clean out the cached dirs before we run these tests.
		_lionboost_get_cache_dirs( '', '', true );
	}

	public static function tearDownAfterClass(): void {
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
	public function testShouldCleanSingleDomain( $i18n, $expected, $config ) {
		$dirsToPreserve = $i18n['dirs_to_preserve'];
		$url            = $expected['lionboost_clean_domain_urls'][0];
		$lang           = $i18n['lang'];
		$cache_path     = _lionboost_get_lionboost_cache_path();

		if ( ! is_null( $config['get_lionboost_i18n_uri'] ) ) {
			Functions\expect( 'get_lionboost_i18n_uri' )->once()->andReturn( $config['get_lionboost_i18n_uri'] );
		} else {
			Functions\expect( 'get_lionboost_i18n_uri' )->never();
		}

		if ( ! is_null( $config['get_lionboost_i18n_home_url'] ) ) {
			Functions\expect( 'get_lionboost_i18n_home_url' )
				->once()
				->with( $lang )
				->andReturn( $config['get_lionboost_i18n_home_url'] );
		} else {
			Functions\expect( 'get_lionboost_i18n_home_url' )->never();
		}

		Functions\expect( 'get_lionboost_i18n_to_preserve' )
			->once()
			->with( $lang, $cache_path )
			->andReturn( $dirsToPreserve );

		$this->stubGetLionBoostParseUrl( $url );

		foreach ( $config['lionboost_rrmdir'] as $dir ) {
			if ( $this->filesystem->is_dir( $dir ) ) {
				$dir = rtrim( $dir, '/' );
				Functions\expect( 'lionboost_rrmdir' )
					->once()
					->with( $dir, $dirsToPreserve, $this->filesystem )
					->andReturnNull();
			} else {
				Functions\expect( 'lionboost_rrmdir' )->never();
			}
		}

		Filters\expectApplied( 'lionboost_clean_domain_urls' )
			->once()
			->with( $expected['lionboost_clean_domain_urls'], $lang )
			->andReturnFirstArg();
		Filters\expectApplied( 'lionboost_url_no_dots' )
			->once()
			->with( false )
			->andReturnFirstArg();

		Actions\expectDone( 'before_lionboost_clean_domain' )
			->once()
			->with( $config['root'], $lang, $url );
		Actions\expectDone( 'after_lionboost_clean_domain' )
			->once()
			->with( $config['root'], $lang, $url );
		Actions\expectDone( 'lionboost_after_clean_domain' )
			->once()
			->with( $lang, $expected['lionboost_clean_domain_urls'] );

		// Run it.
		lionboost_clean_domain( $lang );
	}
}
