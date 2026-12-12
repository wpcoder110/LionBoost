<?php

namespace LionBoost\Tests\Integration\inc\Engine\Admin\Deactivation\Subscriber;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\Engine\Admin\Deactivation\DeactivationIntent::add_data_attribute
 *
 * @group  AdminOnly
 * @group  DeactivationIntent
 */
class Test_AddDataAttribute extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $actions, $expected ) {
		$this->assertSame(
			$expected,
			apply_filters( 'plugin_action_links_lionboost/lionboost.php', $actions )
		);
	}
}
