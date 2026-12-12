<?php

namespace LionBoost\ThirdParty\Plugins;

use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\ThirdParty\PluginCompatibilityInterface;

/**
 * Subscriber for compatibility with Inline Related Posts.
 */
class InlineRelatedPosts implements Subscriber_Interface, PluginCompatibilityInterface {


	/**
	 * Whether the target third-party plugin is active.
	 *
	 * @return bool
	 */
	public static function is_activated(): bool {
		return lionboost_has_constant( 'IRP_PLUGIN_SLUG' );
	}

	/**
	 * Subscriber for Inline Related Posts.
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [ 'lionboost_rucss_inline_content_exclusions' => 'exclude_inline_from_rucss' ];
	}

	/**
	 * Exclude inline style from RUCSS.
	 *
	 * @param array $excluded excluded css.
	 * @return array
	 */
	public function exclude_inline_from_rucss( $excluded ) {
		$excluded[] = '.centered-text-area';
		$excluded[] = '.ctaText';

		return $excluded;
	}
}
