<?php

namespace LionBoost\Tests\Fixtures\classes;

use LionBoost\ThirdParty\PluginCompatibilityInterface;

/**
 * Stub implementing PluginCompatibilityInterface, reporting itself inactive.
 * Used to test PluginResolver's exclusion branch.
 */
class PluginResolverInactivePlugin implements PluginCompatibilityInterface {
	/**
	 * Always reports itself as inactive.
	 *
	 * @return bool
	 */
	public static function is_activated(): bool {
		return false;
	}
}
