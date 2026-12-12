<?php
declare(strict_types=1);

namespace LionBoost\ThirdParty\Plugins\Ads;

use LionBoost\Event_Management\Subscriber_Interface;

class Adthrive implements Subscriber_Interface {
	/**
	 * Returns an array of events that this subscriber wants to listen to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		return [
			'activate_adthrive-ads/adthrive-ads.php' => 'add_delay_js_exclusion',
			'pre_update_option_lionboost_settings'   => [ 'maybe_add_delay_js_exclusion', 10, 2 ],
		];
	}

	/**
	 * Adds adthrive to delay JS exclusion field
	 *
	 * @since 3.9.3
	 *
	 * @return void
	 */
	public function add_delay_js_exclusion() {
		$options = get_option( 'lionboost_settings', [] );

		if (
			! isset( $options['delay_js'] )
			||
			empty( $options['delay_js'] )
		) {
			return;
		}

		$exclusions = $options['delay_js_exclusions'] ?? [];

		if ( in_array( 'adthrive', $exclusions, true ) ) {
			return;
		}

		$exclusions[] = 'adthrive';

		$options['delay_js_exclusions'] = $exclusions;

		update_option( 'lionboost_settings', $options );
	}

	/**
	 * Adds Adthrive pattern when saving LionBoost options and Adthrive is enabled
	 *
	 * @since 3.9.3
	 *
	 * @param array $value     The new, unserialized option value.
	 * @param array $old_value The old option value.
	 *
	 * @return array
	 */
	public function maybe_add_delay_js_exclusion( $value, $old_value ): array {
		if ( ! is_plugin_active( 'adthrive-ads/adthrive-ads.php' ) ) {
			return $value;
		}

		if ( empty( $value['delay_js'] ) ) {
			return $value;
		}

		if (
			isset( $old_value['delay_js'] )
			&&
			$old_value['delay_js'] === $value['delay_js']
		) {
			return $value;
		}

		if (
			isset( $value['delay_js_exclusions'] )
			&&
			in_array( 'adthrive', $value['delay_js_exclusions'], true )
		) {
			return $value;
		}

		$value['delay_js_exclusions'][] = 'adthrive';

		return $value;
	}
}
