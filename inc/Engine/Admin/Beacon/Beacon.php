<?php
declare(strict_types=1);

namespace LionBoost\Engine\Admin\Beacon;

/**
 * Builds the "More info" links shown next to the settings.
 *
 * The original plugin opened a hosted help widget and linked to its vendor's
 * knowledge base. This version only builds links to the plugin's own
 * documentation, and loads no remote script.
 */
class Beacon {
	/**
	 * Default documentation URL.
	 *
	 * @var string
	 */
	const DOCS_URL = 'https://github.com/wpcoder110/LionBoost#readme';

	/**
	 * Returns the documentation link for a topic.
	 *
	 * @param string $doc_id Topic identifier.
	 *
	 * @return array{id:string,url:string}
	 */
	public function get_suggest( $doc_id ) {
		$doc_id = (string) $doc_id;

		/**
		 * Filters the documentation base URL used in the settings page links.
		 *
		 * @param string $url    Documentation URL.
		 * @param string $doc_id Topic identifier.
		 */
		$url = (string) apply_filters( 'lionboost_docs_url', self::DOCS_URL, $doc_id );

		return [
			'id'  => $doc_id,
			'url' => $url,
		];
	}
}
