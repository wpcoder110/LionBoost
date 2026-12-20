<?php

namespace LionBoost\Tests\Integration\inc\ThirdParty\Plugins\Smush;

/**
 * Test class covering \LionBoost\ThirdParty\Plugins\Smush::maybe_deactivate_lionboost_lazyload
 * @group ThirdParty
 * @group Smush
 * @group WithSmush
 * @requires PHP >= 7.4
 */
class Test_MaybeDeactivateLionBoostLazyload extends SmushSubscriberTestCase {
	private $option_hook_prefix = 'pre_get_lionboost_option_';
	private $lionboost_settings;
	private $filters;

	public function set_up() {
		global $wp_filter;

		parent::set_up();

		$this->filters = [
			$this->option_hook_prefix . 'lazyload'         => null,
			$this->option_hook_prefix . 'lazyload_iframes' => null,
			'update_option_lionboost_settings'             => null,
		];

		foreach ( $this->filters as $tag => $list ) {
			if ( ! empty( $wp_filter[ $tag ] ) ) {
				$this->filters[ $tag ] = $wp_filter[ $tag ];
				unset( $wp_filter[ $tag ] );
			}
		}

		$this->lionboost_settings = get_option( 'lionboost_settings', [] );
	}

	public function tear_down() {
		global $wp_filter;

		parent::tear_down();

		foreach ( $this->filters as $tag => $list ) {
			if ( ! empty( $this->filters[ $tag ] ) ) {
				$wp_filter[ $tag ]     = $this->filters[ $tag ];
				$this->filters[ $tag ] = null;
			}
		}

		update_option( 'lionboost_settings', $this->lionboost_settings );

		$this->lionboost_settings = null;
	}

	public function testShouldNotDisableLionBoostLazyLoad() {
		// Smush not enabled, LionBoost enabled.
		$this->setSmushSettings(
			false,
			[]
		);

		$this->setLionBoostSettings(
			[
				'lazyload'         => 1,
				'lazyload_iframes' => 1,
			 ]
		);

		$this->subscriber->maybe_deactivate_lionboost_lazyload();

		$new_settings = $this->getLionBoostLazyloadSettings();

		$this->assertNotEmpty( $new_settings['lazyload'] );
		$this->assertNotEmpty( $new_settings['lazyload_iframes'] );

		// Smush enabled, LionBoost not enabled.
		$this->setSmushSettings(
			true,
			[
				'jpeg'   => true,
				'iframe' => true,
			]
		);

		$this->setLionBoostSettings(
			[
				'lazyload'         => 0,
				'lazyload_iframes' => 0,
			 ]
		);

		$this->subscriber->maybe_deactivate_lionboost_lazyload();

		$new_settings = $this->getLionBoostLazyloadSettings();

		$this->assertEmpty( $new_settings['lazyload'] );
		$this->assertEmpty( $new_settings['lazyload_iframes'] );
	}

	public function testShouldDisableLionBoostLazyLoadForImagesWhenSmushLazyLoadForImagesIsEnabled() {
		$this->setSmushSettings(
			true,
			[
				'jpeg'   => true,
				'iframe' => false,
			]
		);

		$this->setLionBoostSettings(
			[
				'lazyload'         => 1,
				'lazyload_iframes' => 1,
			 ]
		);

		$this->subscriber->maybe_deactivate_lionboost_lazyload();

		$new_settings = $this->getLionBoostLazyloadSettings();

		$this->assertEmpty( $new_settings['lazyload'] );
		$this->assertNotEmpty( $new_settings['lazyload_iframes'] );
	}

	public function testShouldDisableLionBoostLazyLoadForIframesWhenSmushLazyLoadForIframesIsEnabled() {
		$this->setSmushSettings(
			true,
			[
				'jpeg'   => false,
				'iframe' => true,
			]
		);

		$this->setLionBoostSettings(
			[
				'lazyload'         => 1,
				'lazyload_iframes' => 1,
			 ]
		);

		$this->subscriber->maybe_deactivate_lionboost_lazyload();

		$new_settings = $this->getLionBoostLazyloadSettings();

		$this->assertNotEmpty( $new_settings['lazyload'] );
		$this->assertEmpty( $new_settings['lazyload_iframes'] );
	}

	public function testShouldDisableLionBoostBothLazyLoadWhenSmushLazyLoadForImagesAndIframesIsEnabled() {
		$this->setSmushSettings(
			true,
			[
				'jpeg'   => true,
				'iframe' => true,
			]
		);

		$this->setLionBoostSettings(
			[
				'lazyload'         => 1,
				'lazyload_iframes' => 1,
			 ]
		);

		$this->subscriber->maybe_deactivate_lionboost_lazyload();

		$new_settings = $this->getLionBoostLazyloadSettings();

		$this->assertEmpty( $new_settings['lazyload'] );
		$this->assertEmpty( $new_settings['lazyload_iframes'] );
	}

	private function setLionBoostSettings( array $settings ) {
		foreach ( $settings as $setting => $value ) {
			$this->options_data->set( $setting, $value );
		}

		$this->options_api->set( 'settings', $this->options_data->get_options() );
		$this->set_reflective_property( $this->options_data, 'options', $this->subscriber );
	}

	private function getLionBoostLazyloadSettings() {
		$settings = (array) get_option( 'lionboost_settings', [] );

		return [
			'lazyload'         => isset( $settings['lazyload'] ) ? $settings['lazyload'] : null,
			'lazyload_iframes' => isset( $settings['lazyload_iframes'] ) ? $settings['lazyload_iframes'] : null,
		];
	}
}
