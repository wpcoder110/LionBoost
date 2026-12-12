<?php

namespace LionBoost\Tests\Unit\inc\functions;

use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_get_filesystem_perms
 *
 * @group  Files
 * @group  Functions
 */
class Test_LionBoostGetFilesystemPerms extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostGetFilesystemPerms.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnPerms( $type, $constant, $expected ) {
		$actual = lionboost_get_filesystem_perms( $type );
		$this->assertSame( $expected, $actual );
	}
}
