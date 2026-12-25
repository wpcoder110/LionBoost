<?php

defined( 'ABSPATH' ) || exit;

if ( defined( 'DISQUS_VERSION' ) ) :
	/**
	 * Excludes Disqus scripts from JS minification
	 *
	 * @since 2.9
	 *
	 * @param Array $excluded_js An array of JS handles enqueued in WordPress.
	 * @return Array the updated array of handles
	 */
	function lionboost_exclude_js_disqus( $excluded_js ) {
		$excluded_js[] = str_replace( home_url(), '', trailingslashit( plugins_url() ) . 'disqus-comment-system/media/js/disqus.js' );
		$excluded_js[] = str_replace( home_url(), '', trailingslashit( plugins_url() ) . 'disqus-comment-system/media/js/count.js' );

		return $excluded_js;
	}
	add_filter( 'lionboost_exclude_js', 'lionboost_exclude_js_disqus' );
endif;
