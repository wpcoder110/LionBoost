<?php
declare(strict_types=1);

namespace LionBoost\Engine\Common;

trait CommentTrait {
	/**
	 * Kept for compatibility with the optimization classes.
	 *
	 * The upstream plugin added feature markers to the HTML so its support tools could read them.
	 * This plugin sends nothing anywhere, so the HTML is returned unchanged.
	 *
	 * @param string $feature The feature name.
	 * @param string $html    The HTML content.
	 *
	 * @return string
	 */
	public function add_meta_comment( $feature, $html ) {
		return $html;
	}
}
