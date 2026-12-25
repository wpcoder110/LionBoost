<?php

namespace LionBoost\Engine\Media\Lazyload\CSS\Front;

class TagGenerator {

	/**
	 * Generate tags from the mapping of lazyloaded images.
	 *
	 * @param array $mapping Lazyload images mapping.
	 * @param array $loaded Excluded images.
	 * @return string
	 */
	public function generate( array $mapping, array $loaded = [] ): string {
		$mapping        = array_filter(
			$mapping,
			function ( $mapping_item ) use ( $loaded ) {
				foreach ( $loaded as $exclude_item ) {
					if ( $exclude_item['style'] === $mapping_item['style'] ) {
						return false; // Exclude matching elements.
					}
				}
				return true; // Include non-matching elements.
			}
			);
		$mapping        = array_values( $mapping );
		$loaded_content = '';
		foreach ( $loaded as $item ) {
			$loaded_content .= $item['style'];
		}
		// These mappings only exist after processing the rendered page. They are inert data.
		$pairs = esc_attr( wp_json_encode( $mapping, JSON_HEX_TAG | JSON_HEX_AMP ) );
		$css   = implode( '', array_column( $mapping, 'style' ) );
		// Escape style delimiters without changing selector combinators.
		$loaded_content = str_replace( '<', '\\3c ', $loaded_content );
		$css            = str_replace( '<', '\\3c ', $css );
		return '<style id="lb-lazyload-bg-container" data-lionboost-pairs="' . $pairs . '"></style>'
			. '<style id="lb-lazyload-bg-exclusion">' . $loaded_content . '</style>'
			. '<noscript><style id="lb-lazyload-bg-nostyle">' . $css . '</style></noscript>';
	}
}
