<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Actions;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_minify
 * @uses  ::lionboost_direct_filesystem
 *
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostCleanMinify extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanMinify.php';
	private   $valid_extensions  = [ 'css', 'css.gz', 'js', 'js.gz' ];

	public function setUp() : void {
		parent::setUp();

		Functions\when( 'get_current_blog_id' )->justReturn( 1 );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanMinified( $extensions, $expected ) {
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		foreach ( (array) $extensions as $ext ) {
			if ( ! in_array( $ext, $this->valid_extensions, true ) ) {
				continue;
			}
			Actions\expectDone( 'before_lionboost_clean_minify' )->once()->with( $ext );
			Actions\expectDone( 'after_lionboost_clean_minify' )->once()->with( $ext );
		}

		// Run it.
		lionboost_clean_minify( $extensions );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
