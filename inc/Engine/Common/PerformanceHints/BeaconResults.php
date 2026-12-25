<?php
namespace LionBoost\Engine\Common\PerformanceHints;

/** Validate the envelope before the individual controllers sanitize each field. */
final class BeaconResults {
	/** Validate the JSON object envelope before applying per-feature sanitizers. */
	public const ENVELOPE = [ 'options' => [ 'regexp' => '/^\s*\{[^\x00-\x08\x0b\x0c\x0e-\x1f]*\}\s*$/D' ] ];

	private static function image( object $image, bool $nested = false ): object {
		$clean = new \stdClass();
		foreach ( [ 'label', 'type', 'src', 'srcset', 'sizes', 'media', 'bg_set', 'descriptor' ] as $field ) {
			$value = $image->$field ?? null;
			if ( is_string( $value ) && strlen( $value ) <= 65536 && ! preg_match( '/[\x00-\x08\x0b\x0c\x0e-\x1f\x7f]/', $value ) ) {
				$clean->$field = trim( $value );
			}
		}
		if ( ! $nested ) {
			foreach ( [ 'bg_set', 'sources', 'src' ] as $field ) {
				if ( is_array( $image->$field ?? null ) ) {
					$clean->$field = [];
					foreach ( array_slice( $image->$field, 0, 50 ) as $source ) {
						if ( is_object( $source ) ) {
							$clean->{$field}[] = self::image( $source, true );
						}
					}
				}
			}
		}
		return $clean;
	}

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
			$results[ $key ] = [];
			foreach ( array_slice( (array) $items, 0, 500 ) as $item ) {
				if ( 'lcp' === $key && is_object( $item ) ) {
					$results[ $key ][] = self::image( $item );
				} elseif ( 'lcp' !== $key && is_string( $item ) && strlen( $item ) <= 8192 && ! preg_match( '/[<>\x00-\x1f\x7f]/', $item ) ) {
					$results[ $key ][] = trim( $item );
				}
			}
		}
		return $results;
	}
}
