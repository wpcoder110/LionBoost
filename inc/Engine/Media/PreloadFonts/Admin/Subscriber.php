<?php
namespace LionBoost\Engine\Media\PreloadFonts\Admin;

use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\Engine\Media\PreloadFonts\Admin\Settings;

/**
 * Preload Fonts admin subscriber
 *
 * @since 3.19
 */
class Subscriber implements Subscriber_Interface {
	/**
	 * Settings instance
	 *
	 * @var Settings
	 */
	private $settings;

	/**
	 *  Creates an instance of the object.
	 *
	 * @param Settings $settings Settings instance.
	 */
	public function __construct( Settings $settings ) {
		$this->settings = $settings;
	}

	/**
	 * Returns an array of events this subscriber listens to
	 *
	 * @return array[]
	 */
	public static function get_subscribed_events(): array {
		return [
		];
	}

}
