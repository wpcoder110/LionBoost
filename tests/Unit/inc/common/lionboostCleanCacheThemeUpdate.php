<?php

namespace LionBoost\Tests\Unit\inc\common;

use Brain\Monkey\Functions;
use WP_Theme;

/**
 * Test class covering ::lionboost_clean_cache_theme_update
 * @uses   ::lionboost_clean_domain
 *
 * @group  Common
 * @group  Purge
 */
class Test_LionBoostCleanCacheThemeUpdate extends TestCase {
	protected $path_to_test_data = 'lionboostCleanCacheThemeUpdate.php';

	public static function setUpBeforeClass() : void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_TESTS_FIXTURES_DIR . '/WP_Theme.php';
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldDoExpected( $hook_extra, $expected ) {
		if ( empty( $expected['cleaned'] ) ) {
			Functions\expect( 'lionboost_clean_domain' )->never();
		}

		if ( $expected['wp_get_theme'] ) {
			Functions\expect( 'lionboost_clean_domain' )->once()->andReturnNull();
			Functions\expect( 'wp_get_theme' )->once()->andReturnUsing(
				function () {
					return new WP_Theme( 'default', '/themes' );
				}
			);
		}

		lionboost_clean_cache_theme_update( null, $hook_extra );
	}
}
