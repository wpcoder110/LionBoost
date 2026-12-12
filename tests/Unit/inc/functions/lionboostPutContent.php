<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_put_content
 * @uses  ::lionboost_get_filesystem_perms
 * @uses  ::lionboost_direct_filesystem
 *
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostPutContent extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostPutContent.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldPutContent( $file, $content ) {
		Functions\expect( 'lionboost_get_filesystem_perms' )
			->once()
			->with( 'file' )
			->andReturn( 0666 );
		$original_content = $this->filesystem->get_contents( $file );

		$this->assertTrue( lionboost_put_content( $file, $content ) );

		// Check that the file exists.
		$this->assertTrue( $this->filesystem->exists( $file ) );

		// Check the content.
		$new_content = $this->filesystem->get_contents( $file );
		$this->assertNotSame( $original_content, $new_content );
		$this->assertSame( $content, $new_content );
	}
}
