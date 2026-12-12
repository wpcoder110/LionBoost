<?php
namespace LionBoost\ThirdParty\Plugins\PageBuilder;

use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\ThirdParty\PluginCompatibilityInterface;

class BeaverBuilder implements Subscriber_Interface, PluginCompatibilityInterface {
	/**
	 * Whether the target third-party plugin is active.
	 *
	 * @return bool
	 */
	public static function is_activated(): bool {
		return lionboost_has_constant( 'FL_BUILDER_VERSION' );
	}

	/**
	 * Events this subscriber listens to
	 *
	 * @inheritDoc
	 */
	public static function get_subscribed_events() {
		return [
			'fl_builder_before_save_layout' => 'purge_cache',
			'fl_builder_cache_cleared'      => 'purge_cache',
		];
	}

	/**
	 * Purge the cache when the beaver builder layout is updated to update the minified files content & URL
	 *
	 * Previously lionboost_beaver_builder_clean_domain()
	 *
	 * @since 3.6
	 * @author Remy Perona
	 */
	public function purge_cache() {
		lionboost_clean_minify();
		lionboost_clean_domain();
	}
}
