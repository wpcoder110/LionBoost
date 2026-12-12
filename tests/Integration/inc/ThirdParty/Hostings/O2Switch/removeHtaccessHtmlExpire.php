<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\O2Switch;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\O2Switch::remove_htaccess_html_expire
 *
 * @group  O2Switch
 * @group  ThirdParty
 */
class Test_RemoveHtaccessHtmlExpire extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $rules, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_htaccess_mod_expires', $rules )
		);
	}
}
