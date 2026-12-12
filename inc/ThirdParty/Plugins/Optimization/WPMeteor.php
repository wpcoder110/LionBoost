<?php
declare(strict_types=1);

namespace LionBoost\ThirdParty\Plugins\Optimization;

use LionBoost\Event_Management\Subscriber_Interface;

class WPMeteor implements Subscriber_Interface {
	/**
	 * Returns an array of events that this subscriber wants to listen to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		return [
			'lionboost_delay_js_settings_field'       => 'maybe_disable_delay_js_field',
			'activate_wp-meteor/wp-meteor.php'     => 'disable_delay_js',
			'pre_update_option_lionboost_settings' => 'disable_delay_js_on_option_update',
		];
	}

	/**
	 * Disable the delay JS field when WP Meteor is active
	 *
	 * @since 3.9.2
	 *
	 * @param array $field Delay JS field data array.
	 *
	 * @return array
	 */
	public function maybe_disable_delay_js_field( $field ): array {
		if ( ! is_plugin_active( 'wp-meteor/wp-meteor.php' ) ) {
			return $field;
		}

		$field['container_class'][]      = 'lb-isDisabled';
		$field['value']                  = 0;
		$field['input_attr']['disabled'] = 1;
		$field['helper']                 = sprintf(
			// translators: %1$s = plugin name.
			__( 'Delay JS is currently activated in %1$s. If you want to use LionBoost’s delay JS, disable %1$s', 'lionboost' ),
			'WP Meteor'
		);

		return $field;
	}

	/**
	 * Disable delay JS option when WP Meteor is activated
	 *
	 * @since 3.9.2
	 *
	 * @return void
	 */
	public function disable_delay_js() {
		$options = get_option( 'lionboost_settings', [] );

		$options['delay_js'] = 0;

		update_option( 'lionboost_settings', $options );
	}

	/**
	 * Disable delay JS on LionBoost settings update if WP Meteor is active
	 *
	 * @since 3.9.2
	 *
	 * @param mixed $value The new, unserialized option value.
	 *
	 * @return mixed
	 */
	public function disable_delay_js_on_option_update( $value ) {
		if ( ! is_plugin_active( 'wp-meteor/wp-meteor.php' ) ) {
			return $value;
		}

		if ( ! isset( $value['delay_js'] ) ) {
			return $value;
		}

		if ( 0 === (int) $value['delay_js'] ) {
			return $value;
		}

		$value['delay_js'] = 0;

		return $value;
	}
}
