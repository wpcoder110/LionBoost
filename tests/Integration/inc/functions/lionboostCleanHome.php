<?php

declare( strict_types=1 );

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * @group Functions
 * @group Files
 * @group vfs
 * @group Clean
 */
class Test_LionBoostCleanHome extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanHome.php';

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanExpectedFiles( $lang, $expected ) {
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		lionboost_clean_home( $lang );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}

}
