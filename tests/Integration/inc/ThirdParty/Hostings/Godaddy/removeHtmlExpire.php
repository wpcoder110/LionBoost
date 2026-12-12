<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\Godaddy;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\Godaddy::remove_html_expire
 *
 * @group  Godaddy
 * @group  ThirdParty
 */
class Test_RemoveHtmlExpire extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $htaccess_rules, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_htaccess_mod_expires', $htaccess_rules )
		);
	}
}
