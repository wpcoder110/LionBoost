<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Smush;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Smush::is_smush_iframes_lazyload_active
 * @group ThirdParty
 * @group Smush
 * @group WithSmush
 * @requires PHP >= 7.4
 */
class Test_IsSmushIframesLazyloadActive extends SmushSubscriberTestCase {
	/**
	 * @dataProvider addDataProviderThatShouldNotDisableLionBoostLazyLoad
	 */
	public function testShouldNotDisableLionBoostLazyLoad( $lazyload_enabled, array $lazyload_formats ) {
		$this->setSmushSettings( $lazyload_enabled, $lazyload_formats );

		$this->assertNotContains( 'Smush', $this->subscriber->is_smush_iframes_lazyload_active( [] ) );
	}

	/**
	 * @dataProvider addDataProviderThatShouldDisableLionBoostLazyLoad
	 */
	public function testShouldDisableLionBoostLazyLoadWhenAtLeastOneImageFormat( $lazyload_enabled, array $lazyload_formats ) {
		$this->setSmushSettings( $lazyload_enabled, $lazyload_formats );

		$this->assertContains( 'Smush', $this->subscriber->is_smush_iframes_lazyload_active( [] ) );
	}

	public function addDataProviderThatShouldNotDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'isSmushIframesLazyloadActiveNotDisable' );
	}

	public function addDataProviderThatShouldDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'isSmushIframesLazyloadActiveDisable' );
	}
}
