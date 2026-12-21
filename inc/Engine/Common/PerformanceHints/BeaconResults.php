<?php
namespace LionBoost\Engine\Common\PerformanceHints;

/** Validate the envelope before the individual controllers sanitize each field. */
final class BeaconResults {
	public static function decode( string $json ): array {
		if ( strlen( $json ) > 1048576 ) {
			return [];
		}
		$decoded = json_decode( $json, false, 16 );
		if ( ! is_object( $decoded ) ) {
			return [];
		}
		$results = [];
		foreach ( [ 'lcp', 'lrc', 'preload_fonts', 'preconnect_external_domain' ] as $key ) {
			// Older beacons can send an object keyed by resource ID.
			$items = $decoded->$key ?? null;
			if ( ! is_array( $items ) && ! is_object( $items ) ) {
				continue;
			}
			$validate        = 'lcp' === $key ? 'is_object' : 'is_string';
			$results[ $key ] = array_values( array_filter( (array) $items, $validate ) );
		}
		return $results;
	}
}
