<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Fixtures\i18n\i18nTrait;
use WPMedia\PHPUnit\Integration\TestCase;

/**
 * Test class covering ::get_lionboost_i18n_home_url
 * @uses  ::lionboost_has_i18n
 *
 * @group Functions
 * @group i18n
 */
class Test_GetLionBoostI18nHomeUrl extends TestCase {
	use i18nTrait;

	public function set_up() {
		parent::set_up();

		$this->always_qtranxf_convertURL = true;
	}

	public function tear_down() {
		parent::tear_down();

		unset( $GLOBALS['sitepress'], $GLOBALS['q_config'], $GLOBALS['polylang'] );
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnExpected( $lang, $config, $expected ) {
		$this->setUpI18nPlugin( $lang, $config );
		$this->assertSame( $expected, get_lionboost_i18n_home_url( $lang ) );
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, basename( __FILE__, '.php' ) );
	}
}
