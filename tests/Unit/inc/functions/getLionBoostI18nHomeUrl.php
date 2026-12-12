<?php

namespace LionBoost\Tests\Unit\inc\functions;

use Brain\Monkey\Functions;
use LionBoost\Tests\Fixtures\i18n\i18nTrait;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering ::get_lionboost_i18n_home_url
 * @uses  ::lionboost_has_i18n
 *
 * @group Functions
 * @group i18n
 */
class Test_GetLionBoostI18nHomeUrl extends TestCase {
	use i18nTrait;

	protected function setUp(): void {
		parent::setUp();

		$this->always_qtranxf_convertURL = true;
		Functions\when( 'home_url' )->justReturn( 'http://example.org' );
	}

	protected function tearDown(): void {
		unset( $GLOBALS['sitepress'], $GLOBALS['q_config'], $GLOBALS['polylang'] );

		parent::tearDown();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $lang, $config, $expected ) {
		Functions\expect( 'lionboost_has_i18n' )->once()->andReturn( $config['i18n_plugin'] );
		$this->qtrans_convertURL = ( 'qtranslate' === $config['i18n_plugin'] );

		$this->setUpI18nPlugin( $lang, $config );
		$this->assertSame( $expected, get_lionboost_i18n_home_url( $lang ) );
	}
}
