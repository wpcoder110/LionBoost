<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Themes\MinimalistBlogger;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Themes\MinimalistBlogger;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\MinimalistBlogger::exclude_jquery_from_delay_js
 *
 * @group Themes
 */
class Test_excludeJqueryFromDelayJs extends TestCase {
	private $event;
	private $subscriber;

	public function set_up() {
		parent::set_up();

		$container = apply_filters( 'lionboost_container', '' );

		$this->event = $container->get( 'event_manager' );
	}

	public function tear_down() {
		$this->event->remove_subscriber( $this->subscriber );

		parent::tear_down();
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		$this->subscriber = new MinimalistBlogger();

		$this->event->add_subscriber( $this->subscriber );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_delay_js_exclusions', $config['excluded'] )
		);
	}
}
