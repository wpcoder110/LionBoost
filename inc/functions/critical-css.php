<?php
defined( 'ABSPATH' ) || exit;

/** Use the core enqueue system to preserve dependencies, script strategies and CSP attributes. */
function lionboost_enqueue_critical_css() {
	if ( is_admin() || is_404() || is_search() || lionboost_bypass() || lionboost_get_constant( 'DONOTLIONBOOSTOPTIMIZE' )
		|| is_lionboost_post_excluded_option( 'async_css' ) ) {
		return;
	}
	// The theme and WordPress own the critical styles. Never accept or print CSS here.
	if ( '' === trim( wp_get_custom_css() ) || ! has_action( 'wp_head', 'wp_custom_css_cb' ) ) {
		return;
	}

	$loader = LIONBOOST_ASSETS_JS_URL . 'async-css.js';
	if ( ! get_lionboost_option( 'async_css', 0 ) || ! lionboost_local_url( $loader ) ) {
		return;
	}
	wp_enqueue_script( 'lionboost-async-css', $loader, [], LIONBOOST_VERSION, [ 'strategy' => 'defer' ] );
	add_filter( 'lionboost_delay_js_exclusions', 'lionboost_exclude_async_loader' );
	add_filter( 'lionboost_exclude_js', 'lionboost_exclude_async_loader' );
	add_filter( 'style_loader_tag', 'lionboost_defer_styles', PHP_INT_MAX );
}

function lionboost_exclude_async_loader( array $exclusions ): array {
	$exclusions[] = '/async-css.js';
	return $exclusions;
}

/** Preserve the original enqueued tag for browsers without JavaScript. */
function lionboost_defer_styles( string $html ): string {
	if ( ! doing_action( 'wp_head' ) || ! wp_script_is( 'lionboost-async-css', 'enqueued' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( ! $tags->next_tag() || 'LINK' !== $tags->get_tag()
		|| 'stylesheet' !== strtolower( (string) $tags->get_attribute( 'rel' ) )
		|| ! in_array( strtolower( (string) $tags->get_attribute( 'media' ) ), [ '', 'all', 'screen' ], true ) ) {
		return $html;
	}
	foreach ( [ 'data-no-async', 'disabled', 'onload', 'onerror', 'integrity', 'title', 'nonce', 'crossorigin', 'data-lionboost-media' ] as $attr ) {
		if ( null !== $tags->get_attribute( $attr ) ) {
			return $html;
		}
	}
	$href = $tags->get_attribute( 'href' );
	if ( ! lionboost_local_resource( $href ) || ! apply_filters( 'lionboost_async_stylesheet', true, $href ) ) {
		return $html;
	}
	$media = $tags->get_attribute( 'media' ) ?: 'all';
	$tags->set_attribute( 'data-lionboost-media', $media );
	$tags->set_attribute( 'media', 'print' );
	if ( $tags->next_tag() ) {
		return $html;
	}
	$fallback = new WP_HTML_Tag_Processor( $html );
	$fallback->next_tag();
	$fallback->remove_attribute( 'id' );
	return $tags->get_updated_html() . '<noscript>' . $fallback->get_updated_html() . '</noscript>';
}
