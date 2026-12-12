<?php
declare(strict_types=1);

namespace LionBoost\Engine\Abilities;

class Context {
	/**
	 * Determines whether LionBoost abilities are enabled for MCP.
	 *
	 * @return bool True when LionBoost abilities should be registered; false otherwise.
	 */
	public function is_enabled(): bool {
		/**
		 * Filters whether LionBoost abilities are enabled for MCP.
		 *
		 * @param bool $enabled Whether abilities are enabled. Default true.
		 * @return bool
		 */
		return wpm_apply_filters_typed( 'boolean', 'lionboost_enable_abilities', true );
	}
}
