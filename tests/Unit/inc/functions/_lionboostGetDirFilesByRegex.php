<?php

namespace LionBoost\Tests\Unit\inc\functions;

use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::_lionboost_get_dir_files_by_regex()
 *
 * @group Functions
 */
class Test_LionBoostGetDirFilesByRegex extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/_lionboostGetDirFilesByRegex.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnAllPHPFilesInDirectory( $dir, $regex, array $expected ) {
		$actual = [];
		foreach ( _lionboost_get_dir_files_by_regex( $dir, $regex ) as $file ) {
			$actual[] = $file->getFilename();
		}

		$this->assertSame( $expected, $actual );
	}
}
