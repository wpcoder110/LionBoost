<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Smush;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Admin\Options_Data;
use LionBoost\ThirdParty\Plugins\Smush;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Smush::is_smush_lazyload_active
 * @group ThirdParty
 * @group Smush
 */
class Test_IsSmushLazyloadActive extends SmushSubscriberTestCase {
	public function setUp() : void {
		parent::setUp();
		Functions\stubTranslationFunctions();
	}

	/**
	 * @dataProvider addDataProviderThatShouldNotDisableLionBoostLazyLoad
	 */
	public function testShouldNotDisableLionBoostLazyLoad( $lazyload_enabled, array $lazyload_formats ) {
		$subscriber = new Smush( Mockery::mock( Options::class ), Mockery::mock( Options_Data::class ) );

		$this->mock_is_smush_lazyload_enabled( $lazyload_enabled, $lazyload_formats );

		$this->assertNotContains( 'Smush', $subscriber->is_smush_lazyload_active( [] ) );
	}

	/**
	 * @dataProvider addDataProviderThatShouldDisableLionBoostLazyLoad
	 */
	public function testShouldDisableLionBoostLazyLoadWhenAtLeastOneImageFormat( $lazyload_enabled, array $lazyload_formats ) {

		$subscriber = new Smush( Mockery::mock( Options::class ), Mockery::mock( Options_Data::class ) );

		$this->mock_is_smush_lazyload_enabled( $lazyload_enabled, $lazyload_formats );

		$this->assertContains( 'Smush', $subscriber->is_smush_lazyload_active( [] ) );
	}

	public function addDataProviderThatShouldNotDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'isSmushLazyloadActiveNotDisable' );
	}

	public function addDataProviderThatShouldDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'isSmushLazyloadActiveDisable' );
	}
}
