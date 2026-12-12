<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Fixtures\i18n\i18nTrait;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_domain
 * @uses  ::get_lionboost_i18n_home_url
 * @uses  ::get_lionboost_i18n_to_preserve
 * @uses  ::get_lionboost_i18n_uri
 * @uses  ::get_lionboost_parse_url
 * @uses  ::lionboost_get_constant
 * @uses  ::lionboost_rrmdir
 * @uses  ::_lionboost_get_cache_dirs
 *
 * @group Functions
 * @group Files
 * @group vfs
 * @group Clean
 */
class Test_LionBoostCleanDomain extends FilesystemTestCase {
	use i18nTrait;

	protected $path_to_test_data = '/inc/functions/lionboostCleanDomain.php';

	public function tear_down() {
		parent::tear_down();

		unset( $GLOBALS['sitepress'], $GLOBALS['q_config'], $GLOBALS['polylang'] );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanSingleDomain( $i18n, $expected ) {
		$this->dumpResults = isset( $expected['dump_results'] ) ? $expected['dump_results'] : false;
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );
		$this->setUpI18nPlugin( $i18n['lang'], $i18n );

		if ( isset( $expected['debug'] ) && $expected['debug'] ) {
			$GLOBALS['debug_fs'] = true;
		}

		// Run it.
		lionboost_clean_domain( $i18n['lang'] );

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
