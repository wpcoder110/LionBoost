<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_cache_busting
 * @uses  ::lionboost_direct_filesystem
 *
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostCleanCacheBusting extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanCacheBusting.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanMinified( $extensions, $expected ) {
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		// Run it.
		lionboost_clean_cache_busting( $extensions );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
