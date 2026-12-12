<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\O2Switch;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Hostings\O2Switch;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\O2Switch::remove_regex_from_purge_url
 *
 * @group  O2Switch
 * @group  ThirdParty
 */
class Test_RemoveRegexFromPurgeUrl extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $input, $expected ) {
		$full_purge_url = isset( $input['full_purge_url'] ) ? $input['full_purge_url'] : '' ;
		$main_purge_url = isset( $input['main_purge_url'] ) ? $input['main_purge_url'] : '' ;
		$regex          = isset( $input['regex'] ) ? $input['regex'] : '' ;

		$this->assertSame(
			$expected,
			apply_filters('lionboost_varnish_purge_url', $full_purge_url, $main_purge_url, $regex )
		);
	}
}
