<?php
declare(strict_types=1);

namespace LionBoost\Engine\Media\Fonts\Admin;

use LionBoost\Engine\Admin\Settings\Settings;
use LionBoost\Engine\Media\Fonts\Admin\Settings as FontsSettings;
use LionBoost\Event_Management\Subscriber_Interface;

class Subscriber implements Subscriber_Interface {
	/**
	 * Fonts Settings instance
	 *
	 * @var FontsSettings
	 */
	private $settings;

	/**
	 * Instantiate the class
	 *
	 * @param FontsSettings $settings Fonts Settings instance.
	 */
	public function __construct( FontsSettings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Returns an array of events this listens to
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		return [
			'lionboost_first_install_options' => [ 'add_option', 16 ],
			'lionboost_input_sanitize'        => [ 'sanitize_option', 10, 2 ],
		];
	}

	/**
	 * Add the images dimensions option to the LionBoost options array
	 *
	 * @param array $options LionBoost options array.
	 *
	 * @return array
	 */
	public function add_option( array $options ): array {
		return $this->settings->add_option( $options );
	}

	/**
	 * Sanitizes the option value when saving from the settings page
	 *
	 * @param array    $input    Array of sanitized values after being submitted by the form.
	 * @param Settings $settings Settings class instance.
	 *
	 * @return array
	 */
	public function sanitize_option( array $input, Settings $settings ): array {
		return $this->settings->sanitize_option_value( $input, $settings );
	}

}
