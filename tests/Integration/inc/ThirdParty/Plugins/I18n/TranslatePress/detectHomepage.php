<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\I18n\TranslatePress;

use TRP_Url_Converter;
use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\I18n\TranslatePress::detect_homepage
 * @group TranslatePress
 */
class Test_detectHomepage extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		TRP_Url_Converter::$lang = $config['language'];

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_saas_is_home_url', $config['home_url'], $config['url'] )
		);
	}
}
