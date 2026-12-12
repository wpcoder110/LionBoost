<?php
namespace LionBoost\Tests\Unit\inc\ThirdParty\Hostings\Godaddy;

use Brain\Monkey\Functions;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Hostings\Godaddy;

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
		$godaddy = new Godaddy();

		$this->assertSame(
			$expected,
			$godaddy->remove_html_expire( $htaccess_rules )
		);
	}
}
