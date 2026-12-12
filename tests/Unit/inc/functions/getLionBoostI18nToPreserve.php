<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * Test class covering ::get_lionboost_i18n_to_preserve
 *
 * @uses  ::lionboost_has_i18n
 * @uses  ::get_lionboost_i18n_code
 * @uses  ::get_lionboost_i18n_home_url
 * @uses  ::get_lionboost_parse_url
 *
 * @group Functions
 * @group i18n
 */
class Test_GetLionBoostI18nToPreserve extends TestCase {

	protected function setUp(): void {
		parent::setUp();

		Functions\when( 'home_url' )->justReturn( 'http://example.org' );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpected( $current_lang, $config, $expected, $mocks ) {
		if ( array_key_exists( 'lionboost_has_i18n', $mocks ) && is_null( $mocks['lionboost_has_i18n'] ) ) {
			Functions\expect( 'lionboost_has_i18n' )->never();
		} else {
			Functions\expect( 'lionboost_has_i18n' )->once()->andReturn( $config['lionboost_has_i18n'] );
		}

		if ( is_null( $mocks['get_lionboost_i18n_code'] ) ) {
			Functions\expect( 'get_lionboost_i18n_code' )->never();
		} else {
			Functions\expect( 'get_lionboost_i18n_code' )->once()->andReturn( $mocks['get_lionboost_i18n_code'] );
		}

		if ( is_null( $mocks['get_lionboost_i18n_home_url'] ) ) {
			Functions\expect( 'get_lionboost_i18n_home_url' )->never();
			Functions\expect( 'get_lionboost_parse_url' )->never();
		} else {
			foreach ( $mocks['get_lionboost_i18n_home_url'] as $mock_lang => $i18n_home_url ) {
				Functions\expect( 'get_lionboost_i18n_home_url' )
					->once()
					->with( $mock_lang )
					->andReturn( $i18n_home_url );
			}

			foreach ( $mocks['get_lionboost_parse_url'] as $i18n_home_url => $parse_url ) {
				Functions\expect( 'get_lionboost_parse_url' )
					->once()
					->with( $i18n_home_url )
					->andReturn( $parse_url );
			}

			Functions\expect( 'lionboost_get_constant' )
				->atLeast()
				->with( 'LIONBOOST_CACHE_PATH' )
				->andReturn( 'vfs://public/wp-content/cache/lionboost/' );

			Filters\expectApplied( 'lionboost_langs_to_preserve' )->once()->with( $expected );
		}

		$this->assertSame( $expected, get_lionboost_i18n_to_preserve( $current_lang ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, basename( __FILE__, '.php' ) );
	}
}
