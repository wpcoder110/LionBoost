<?php

namespace LionBoost\Tests\Integration\inc\Engine\Media\PreconnectExternalDomains\Frontend\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Media\PreconnectExternalDomains\Frontend\Subscriber::get_exclusions
 *
 * @group PerformanceHints
 */
class Test_GetExclusions extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		set_transient( 'lionboost_dynamic_lists', $config['get_lists'] );

		$this->assertSame(
			$expected,
			wpm_apply_filters_typed( 'string[]', 'preconnect_external_domain_exclusions', [] )
		);
	}
}
