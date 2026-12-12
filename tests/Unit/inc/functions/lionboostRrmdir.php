<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Actions;
use LionBoost\Tests\Unit\FilesystemTestCase;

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
		$to_delete = $this->filesystem->getUrl( $to_delete );
		$this->generateEntriesShouldExistAfter( $expected['removed'] );

		// Check the action events.
		Actions\expectDone( 'before_lionboost_rrmdir' )->times( $expected['before_lionboost_rrmdir'] );
		Actions\expectDone( 'after_lionboost_rrmdir' )->times( $expected['after_lionboost_rrmdir'] );

		// Run it.
		lionboost_rrmdir( $to_delete, $to_preserve );

		$dump_results = isset( $expected['dump_results'] );
		$this->checkEntriesDeleted( $expected['removed'] );
		$this->checkShouldNotDeleteEntries( $dump_results );
	}
}
