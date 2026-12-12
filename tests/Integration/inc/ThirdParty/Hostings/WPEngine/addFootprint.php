<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Hostings\WPEngine;

use LionBoost\Tests\Integration\TestCase;

/**
 * Test class covering \LionBoost\ThirdParty\Hostings\WPEngine::add_footprint
 * @uses   ::lionboost_get_constant
 *
 * @group  WPEngine
 * @group  ThirdParty
 */
class Test_AddFootprint extends TestCase {
	public function set_up() {
		parent::set_up();

		$this->unregisterAllCallbacksExcept( 'lionboost_buffer', 'add_footprint', 50 );
	}

	public function tear_down() {
		$this->restoreWpHook( 'lionboost_buffer' );

		parent::tear_down();
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldAddFootprint( $white_label_footprint, $html, $expected ) {
		if ( $white_label_footprint ) {
			$this->white_label_footprint = $white_label_footprint;
		}
		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_buffer', $html )
		);
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__ . '/Int', 'addFootprint' );
	}
}
