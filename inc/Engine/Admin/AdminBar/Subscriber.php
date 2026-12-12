<?php
declare(strict_types=1);

namespace LionBoost\Engine\Admin\AdminBar;

use LionBoost\Event_Management\Subscriber_Interface;

/**
 * Loads the stylesheet that keeps the LionBoost admin bar item visible on mobile.
 */
class Subscriber implements Subscriber_Interface {
	/**
	 * Capabilities giving access to the LionBoost admin bar node.
	 *
	 * Duplicated from lionboost_admin_bar() (inc/common/admin-bar.php): keep both lists in sync.
	 * Here it only avoids loading the stylesheet for users who cannot see the node.
	 *
	 * @var string[]
	 */
	private const CAPABILITIES = [
		'lionboost_manage_options',
		'lionboost_purge_cache',
		'lionboost_preload_cache',
	];

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events(): array {
		return [
			'admin_enqueue_scripts' => 'enqueue_admin_bar_style',
			'wp_enqueue_scripts'    => 'enqueue_admin_bar_style',
		];
	}

	/**
	 * Enqueues the admin bar stylesheet in the admin and on the front end.
	 *
	 * @return void
	 */
	public function enqueue_admin_bar_style(): void {
		if ( ! is_admin_bar_showing() || ! $this->has_capability() ) {
			return;
		}

		wp_enqueue_style(
			'lb-admin-bar',
			lionboost_get_constant( 'LIONBOOST_ASSETS_CSS_URL' ) . 'lb-admin-bar.css',
			[ 'admin-bar' ],
			lionboost_get_constant( 'LIONBOOST_VERSION' )
		);
	}

	/**
	 * Checks if the current user can see the LionBoost admin bar node.
	 *
	 * @return bool
	 */
	private function has_capability(): bool {
		foreach ( self::CAPABILITIES as $capability ) {
			if ( current_user_can( $capability ) ) {
				return true;
			}
		}

		return false;
	}
}
