<?php
declare(strict_types=1);

namespace LionBoost\Engine\Plugin;

use LionBoost\Event_Management\Subscriber_Interface;

class OptionsBackupSubscriber implements Subscriber_Interface {

	/**
	 * Options backup service.
	 *
	 * @var OptionsBackup
	 */
	private $backup;

	/**
	 * Constructor.
	 *
	 * @param OptionsBackup $backup Options backup service.
	 */
	public function __construct( OptionsBackup $backup ) {
		$this->backup = $backup;
	}

	/**
	 * {@inheritdoc}
	 */
	public static function get_subscribed_events(): array {
		return [
		];
	}

}
