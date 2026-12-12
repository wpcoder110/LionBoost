<?php

namespace LionBoost\Tests\Integration\inc\functions;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering ::get_lionboost_option
 * @uses   \LionBoost\Admin\Options
 * @uses   \LionBoost\Admin\Options_Data
 *
 * @group  Options
 * @group  Functions
 */
class Test_GetLionBoostOption extends TestCase {

	/**
	 * Sets up an active LionBoostCDN subscription.
	 */
	public function set_up() {
		parent::set_up();

		// An active subscription keeps the CDN from being forced off by the licence check.
		set_transient( 'lionboostcdn_status', [ 'subscription_status' => 'running' ] );
	}

	/**
	 * Removes the subscription transient.
	 */
	public function tear_down() {
		delete_transient( 'lionboostcdn_status' );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpectedOptionValue( $option, $default, $expected ) {
		$this->assertSame( $expected, get_lionboost_option( $option, $default ) );
	}
}
