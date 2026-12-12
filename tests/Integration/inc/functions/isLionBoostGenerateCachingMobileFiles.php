<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering ::is_lionboost_generate_caching_mobile_files
 * @uses   ::get_lionboost_option
 *
 * @group  Options
 * @group  Functions
 */
class Test_IsLionBoostGenerateCachingMobileFiles extends TestCase {
	protected static $use_settings_trait = true;

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpectedOptionValue( array $settings, $expected ) {
		$this->mergeExistingSettingsAndUpdate( $settings );
		$this->assertSame( $expected, is_lionboost_generate_caching_mobile_files() );
	}
}
