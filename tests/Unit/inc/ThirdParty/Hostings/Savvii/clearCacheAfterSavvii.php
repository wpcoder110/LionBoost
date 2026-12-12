<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Savvii;

use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Hostings\Savvii;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Savvii::clear_cache_after_savvii
 * @group Savvii
 * @group ThirdParty
 */
class Test_ClearCacheAfterSavvii extends TestCase {
	public static function setUpBeforeClass(): void {
		require_once LIONBOOST_TESTS_FIXTURES_DIR . '/inc/ThirdParty/Hostings/Savvii/CacheFlusherPlugin.php';
	}

	protected function tearDown(): void {
		unset( $_REQUEST['warpdrive_flush_now'] );
		unset( $_REQUEST['warpdrive_domainflush_now'] );

		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		$savvii = new Savvii();

		Functions\when( 'current_user_can' )->justReturn( true );

		if ( isset( $config['warpdrive_flush_now'] ) ) {
			$_REQUEST['warpdrive_flush_now'] = true;

			Functions\expect( 'check_admin_referer' )
				->once()
				->with( 'warpdrive_flush_now' )
				->andReturn( true );
		} else {
			Functions\expect( 'check_admin_referer' )
				->never();
		}

		if ( isset( $config['warpdrive_domainflush_now'] ) ) {
			$_REQUEST['warpdrive_domainflush_now'] = true;

			Functions\expect( 'check_admin_referer' )
				->once()
				->with( 'warpdrive_domainflush_now' )
				->andReturn( true );
		} else {
			Functions\expect( 'check_admin_referer' )
				->never();
		}

		if ( $expected ) {
			Functions\expect( 'lionboost_clean_domain' )->once();
			Functions\expect( 'run_lionboost_bot' )->once();
			Functions\expect( 'run_lionboost_sitemap_preload' )->once();
		} else {
			Functions\expect( 'lionboost_clean_domain' )->never();
			Functions\expect( 'run_lionboost_bot' )->never();
			Functions\expect( 'run_lionboost_sitemap_preload' )->never();
		}

		$savvii->clear_cache_after_savvii();
	}
}
