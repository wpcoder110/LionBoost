<?php
namespace LionBoost\Tests\Unit\inc\functions;

use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::_lionboost_get_cache_dirs
 *
 * @group Files
 * @group vfs
 * @group Clean
 */
class Test__LionBoostGetRecursiveDirFilesByRegex extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/_lionboostGetRecursiveDirFilesByRegex.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldGetFiles( $config, $expected ) {
		$regex = isset( $config['regex'] ) ? $config['regex'] : '';

		$actual = [];
		$actual_files = _lionboost_get_recursive_dir_files_by_regex( $regex );
		foreach ( $actual_files as $item ) {
			$actual[] = $item->getPathName();
		}
		$this->assertEquals($expected, $actual);

	}

}
