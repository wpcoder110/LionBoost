<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Actions;
use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\FilesystemTestCase;

/**
 * Test class covering ::lionboost_clean_home_feeds
 * @uses  ::lionboost_direct_filesystem
 *
 * @group Functions
 * @group Files
 * @group vfs
 */
class Test_LionBoostCleanHomeFeeds extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/functions/lionboostCleanHomeFeeds.php';

	protected function tearDown(): void {
		// Reset after each test.
		remove_filter( 'lionboost_cache_reject_uri', 'lionboost_cache_feed' );

		parent::tearDown();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldExpected( $config, $expected ) {
		$this->generateEntriesShouldExistAfter( $expected['cleaned'] );

		Functions\when('url_to_postid')->justReturn();

		if($config['cache_feed']){
			add_filter( 'lionboost_cache_reject_uri', 'lionboost_cache_feed' );
			Functions\expect( 'get_feed_link' )
				->andReturn( $config['urls'][0] );
			Functions\expect( 'get_feed_link' )
				->with( 'comments_' )
				->andReturn( $config['urls'][1] );

			Functions\when( 'wp_parse_url' )->justReturn( null );

			Functions\expect('lionboost_clean_files');

			Actions\expectDone( 'before_lionboost_clean_home_feeds' )
				->once()->with( true );
			Actions\expectDone( 'after_lionboost_clean_home_feeds' )
				->once()->with( true );
		}
		lionboost_clean_home_feeds();

		$this->checkEntriesDeleted( $expected['cleaned'] );
		$this->checkShouldNotDeleteEntries();
	}
}
