<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPXCloud;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPXCloud::append_cache_control_header
 *
 * @group  WPXCloud
 */
class Test_RemoveHtaccessHtmlExpire extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'after_lionboost_htaccess_rules', '' )
		);
	}
}
