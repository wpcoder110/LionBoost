<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::_lionboost_normalize_path
 * @uses  ::_lionboost_is_windows_fs
 *
 * @group Files
 * @group vfs
 * @group Clean
 * @group normalize
 */
class Test__LionBoostNormalizePath extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/_lionboostNormalizePath.php';

	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		// Reset before starting.
		_lionboost_is_windows_fs( true );
	}

	protected function tearDown(): void {
		// Reset after each test.
		_lionboost_is_windows_fs( true );

		parent::tearDown();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldNormalizePath( $config, $expected ) {
		$path       = array_key_exists( 'path', $config ) ? $config['path'] : '';
		$escape     = array_key_exists( 'escape', $config ) ? $config['escape'] : '';
		$force      = array_key_exists( 'force', $config ) ? $config['force'] : '';
		$is_windows = array_key_exists( 'is_windows', $config ) ? $config['is_windows'] : false;

		Functions\expect( '_lionboost_is_windows_fs' )
			->once()
			->with( $path )
			->andReturn( $is_windows );

		$this->assertSame( $expected, _lionboost_normalize_path( $path, $escape, $force ) );
	}
}
