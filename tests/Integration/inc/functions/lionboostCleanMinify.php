<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\FilesystemTestCase;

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

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanMinified( $extensions, $expected ) {
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		// Run it.
		lionboost_clean_minify( $extensions );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
