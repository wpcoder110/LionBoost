<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\RevolutionSlider;

use LionBoost\Tests\Integration\TestCase;
/**
 * Test class covering \LionBoost\ThirdParty\Plugins\RevolutionSlider::exclude_defer_js
 *
 * @group  RevolutionSlider
 * @group  ThirdParty
 */
class Test_ExcludeDeferJs extends TestCase {

	public function testShouldExcludeFromDeferJSJQuery() {
		$expected_defer_js = [
			'/jquery-?[0-9.]*(.min|.slim|.slim.min)?.js',
		    '/jquery-migrate(.min)?.js',
		];
		$this->assertSame( $expected_defer_js, apply_filters( 'lionboost_exclude_defer_js', [] ) );
	}
}
