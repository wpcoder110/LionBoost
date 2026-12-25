<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\PreloadFonts\Frontend\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\PreloadFonts\Frontend\Subscriber::get_external_font_exclusions
 *
 * @group PerformanceHints
 */
class Test_GetExternalFontExclusions extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		set_transient( 'lionboost_dynamic_lists', $config['get_lists'] );

		$this->assertSame(
			$expected,
			wpm_apply_filters_typed( 'string[]', 'lionboost_external_font_exclusions', [] )
		);
	}
}
