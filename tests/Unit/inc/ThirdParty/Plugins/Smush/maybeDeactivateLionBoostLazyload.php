<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Plugins\Smush;

use Mockery;
use LionBoost\ThirdParty\Plugins\Smush;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Smush::maybe_deactivate_lionboost_lazyload
 * @group ThirdParty
 * @group Smush
 */
class Test_MaybeDeactivateLionBoostLazyload extends SmushSubscriberTestCase {
	private $subscriber;

	/**
	 * @dataProvider addDataProviderThatShouldNotDisableLionBoostLazyLoad
	 */
	public function testShouldNotDisableLionBoostLazyLoad( $lazyload_enabled, array $lazyload_formats, array $lionboostSettings ) {

		$this->mock_is_smush_lazyload_enabled( $lazyload_enabled, $lazyload_formats );

		call_user_func_array( [ $this, 'setAssertsAndSubscriber' ], $lionboostSettings );

		$this->subscriber->maybe_deactivate_lionboost_lazyload();
	}

	/**
	 * @dataProvider addDataProviderThatShouldDisableLionBoostLazyLoad
	 */
	public function testShouldDisableLionBoostLazyLoad( $lazyload_enabled, array $lazyload_formats, array $lionboostSettings ) {
		$this->mock_is_smush_lazyload_enabled( $lazyload_enabled, $lazyload_formats );

		call_user_func_array( [ $this, 'setAssertsAndSubscriber' ], $lionboostSettings );

		$this->subscriber->maybe_deactivate_lionboost_lazyload();
	}

	private function setAssertsAndSubscriber( $getLazyload, $getLazyloadIframes, $setLazyload, $setLazyloadIframes ) {
		$options      = Mockery::mock( 'LionBoost\Admin\Options' );
		$options_data = Mockery::mock( 'LionBoost\Admin\Options_Data' );
		$options_data
			->shouldReceive( 'get' )
			->andReturnUsing(
				function ( $setting, $default = '' ) use ( $getLazyload, $getLazyloadIframes ) {
					if ( 'lazyload' === $setting ) {
						return $getLazyload;
					}
					if ( 'lazyload_iframes' === $setting ) {
						return $getLazyloadIframes;
					}
					return $default;
				}
			);

		$setLazyload        = $setLazyload ? 1 : 0;
		$setLazyloadIframes = $setLazyloadIframes ? 1 : 0;
		$setCount           = min( $setLazyload + $setLazyloadIframes, 1 );
		$options_data
			->shouldReceive( 'set' )
			->times( $setLazyload )
			->with( 'lazyload', 0 );

		$options_data
			->shouldReceive( 'set' )
			->times( $setLazyloadIframes )
			->with( 'lazyload_iframes', 0 );

		$options_data
			->shouldReceive( 'get_options' )
			->times( $setCount );

		$options
			->shouldReceive( 'set' )
			->times( $setCount );

		$this->subscriber = new Smush( $options, $options_data );
	}

	public function addDataProviderThatShouldNotDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'maybeDeactivateLionBoostLazyloadNotDisable' );
	}

	public function addDataProviderThatShouldDisableLionBoostLazyLoad() {
		return $this->getTestData( __DIR__, 'maybeDeactivateLionBoostLazyloadDisable' );
	}
}
