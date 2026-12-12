<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\LazyRenderContent\Context;

use LionBoost\Engine\Common\Context\ContextInterface;

class Context implements ContextInterface {
	/**
	 * Determine if the action is allowed.
	 *
	 * @param array $data Data to pass to the context.
	 * @return bool
	 */
	public function is_allowed( array $data = [] ): bool {
		/**
		 * Filters to manage lazy render content optimization
		 *
		 * @param bool $allow True to allow, false otherwise.
		 */
		return wpm_apply_filters_typed( 'boolean', 'lionboost_lrc_optimization', true );
	}
}
