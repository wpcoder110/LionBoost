<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Themes\Flatsome;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Themes\Flatsome;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Flatsome::preserve_patterns
 *
 * @group Themes
 */
class Test_PreservePatterns extends TestCase {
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
		$this->subscriber = new Flatsome();

		$this->event->add_subscriber( $this->subscriber );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_rucss_inline_content_exclusions', $config['excluded'] )
		);
	}

}
