<?php
/** Network policy for LionBoost's own requests. */
defined( 'ABSPATH' ) || exit;

function lionboost_offline(): bool {
	$options = get_option( LIONBOOST_SLUG, [] );
	return ! isset( $options['offline_mode'] ) || ! empty( $options['offline_mode'] );
}

function lionboost_local_url( $url ): bool {
	if ( ! is_string( $url ) || '' === $url || preg_match( '/[\x00-\x20\x7f\\\\]/', $url ) ) {
		return false;
	}
	$parts = wp_parse_url( $url );
	if ( empty( $parts['host'] ) || isset( $parts['user'] ) || isset( $parts['pass'] ) ) {
		return false;
	}
	$scheme = strtolower( $parts['scheme'] ?? '' );
	if ( ! in_array( $scheme, [ 'http', 'https' ], true ) ) {
		return false;
	}
	$port = 'https' === $scheme ? 443 : 80;
	foreach ( [ home_url(), site_url() ] as $site ) {
		$base = wp_parse_url( $site );
		if ( $scheme === strtolower( $base['scheme'] ?? '' )
			&& 0 === strcasecmp( $parts['host'], $base['host'] ?? '' )
			&& ( $parts['port'] ?? $port ) === ( $base['port'] ?? $port ) ) {
			return true;
		}
	}
	return false;
}

function lionboost_local_resource( $url ): bool {
	if ( is_string( $url ) && 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return ! preg_match( '/[\x00-\x20\x7f\\\\]/', $url );
	}
	return lionboost_local_url( $url );
}

function lionboost_http_request( $url, $args = [] ) {
	if ( lionboost_offline() ) {
		if ( ! lionboost_local_url( $url ) ) {
			return new WP_Error( 'lionboost_offline', __( 'Offline mode blocked an external request.', 'lionboost' ) );
		}
		$args['redirection'] = 0;
	}
	return wp_remote_request( $url, $args );
}

function lionboost_http_get( $url, $args = [] ) {
	if ( ! lionboost_offline() ) {
		return wp_remote_get( $url, $args );
	}
	$args['method'] = 'GET';
	return lionboost_http_request( $url, $args );
}

function lionboost_safe_http_get( $url, $args = [] ) {
	if ( ! lionboost_offline() ) {
		return wp_safe_remote_get( $url, $args );
	}
	$args['reject_unsafe_urls'] = true;
	return lionboost_http_get( $url, $args );
}

function lionboost_register_network_policy() {
	if ( ! lionboost_offline() ) {
		return;
	}
	add_filter( 'lionboost_preconnect_external_domains_optimization', '__return_false', PHP_INT_MAX );
	add_filter( 'lionboost_cdn_insert_resource_hints', '__return_false', PHP_INT_MAX );
	add_filter( 'lionboost_specify_image_dimensions_for_distant', '__return_false', PHP_INT_MAX );
	add_filter( 'lionboost_database_optimization_post_args', 'lionboost_no_loopback_redirects', PHP_INT_MAX );
	if ( ! is_admin() ) {
		foreach ( [ 'host_fonts_locally', 'lazyload_youtube', 'cdn', 'minify_google_fonts' ] as $option ) {
			add_filter( 'pre_get_lionboost_option_' . $option, '__return_zero', PHP_INT_MAX );
		}
		add_filter( 'pre_get_lionboost_option_dns_prefetch', '__return_empty_array', PHP_INT_MAX );
	}
}

function lionboost_no_loopback_redirects( $args ) {
	$args['redirection'] = 0;
	return $args;
}
