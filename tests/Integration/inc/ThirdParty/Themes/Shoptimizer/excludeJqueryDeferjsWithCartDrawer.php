<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Themes\Shoptimizer;

use LionBoost\Tests\Integration\TestCase;
use Brain\Monkey\Functions;
use LionBoost\ThirdParty\Themes\Shoptimizer;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Shoptimizer::exclude_jquery_deferjs_with_cart_drawer
 *
 * @group Themes
 */
class TestExcludeJqueryDeferjsWithCartDrawer extends TestCase {
	private $container;
	private $event;
	private $subscriber;

	public function set_up() {
		parent::set_up();

		$this->container = apply_filters( 'lionboost_container', '' );
		$this->event     = $this->container->get( 'event_manager' );
	}

	public function tear_down() {
		$this->event->remove_subscriber( $this->subscriber );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->subscriber = new Shoptimizer();

		$this->event->add_subscriber( $this->subscriber );

		Functions\when( 'shoptimizer_get_option' )->justReturn( $config['option'] );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_exclude_defer_js', $config['exclusions'] )
		);
	}
}
