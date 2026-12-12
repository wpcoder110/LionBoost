<?php

namespace LionBoost\Tests\Unit\inc\functions;

use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_is_stream
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostIsStream extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostIsStream.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpected( $path, $expected ) {
		 $this->assertSame( $expected, lionboost_is_stream( $path ) );
	}
}
