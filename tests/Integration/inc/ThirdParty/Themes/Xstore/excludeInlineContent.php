<?php
namespace LionBoost\Tests\Integration\inc\ThirdParty\Themes\Xstore;

use LionBoost\Tests\Integration\TestCase;
use LionBoost\ThirdParty\Themes\Xstore;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Xstore::exclude_inline_content
 *
 * @group Themes
 */
class Test_ExcludeInlineContent extends TestCase {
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
		$this->subscriber = new Xstore();

		$this->event->add_subscriber( $this->subscriber );

		$this->assertSame(
			$expected,
			apply_filters( 'lionboost_rucss_inline_content_exclusions', $config['excluded'] )
		);
	}
}
