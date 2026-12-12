<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::lionboost_rrmdir
 * @uses  ::lionboost_direct_filesystem
 *
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostRrmdir extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostRrmdir.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldRecursivelyRemoveFilesAndDirectories( $to_delete, $to_preserve, $expected ) {
		$to_delete         = $this->filesystem->getUrl( $to_delete );
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['removed'] );

		// Run it.
		lionboost_rrmdir( $to_delete, $to_preserve );

		$this->checkEntriesDeleted( $expected['removed'] );
		$this->checkShouldNotDeleteEntries();
	}
}
