<?php

namespace LionBoost\Tests\Unit\inc\functions;

use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::_lionboost_get_php_files_in_dir()
 *
 * @group Functions
 */
class Test_LionBoostGetDirectoryPHPFilesArray extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostGetPHPFilesInDir.php';

	public static function setUpBeforeClass() : void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_PLUGIN_ROOT . '/inc/functions/files.php';
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnAllPHPFilesInDirectory( $dir, array $expected ) {
		$actual = [];
		foreach ( _lionboost_get_php_files_in_dir( $dir ) as $file ) {
			$actual[] = $file->getFilename();
		}

		$this->assertSame( $expected, $actual );
	}
}
