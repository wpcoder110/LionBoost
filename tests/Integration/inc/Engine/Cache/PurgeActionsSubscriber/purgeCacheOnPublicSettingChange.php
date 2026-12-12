<?php
namespace LionBoost\Tests\Integration\inc\Engine\Cache\PurgeActionsSubscriber;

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
class Test_PurgeCacheOnPublicSettingChange extends FilesystemTestCase {
	use i18nTrait;

	protected $path_to_test_data = '/inc/Engine/Cache/PurgeActionsSubscriber/purgeCacheOnPublicSettingChange.php';

	public function tear_down() {
		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldCleanSingleDomain( $config, $expected ) {
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );
		if(get_option('blog_public') == "1"){
			update_option( 'blog_public', '0' );
		}else{
			update_option( 'blog_public', '1' );
		}

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
