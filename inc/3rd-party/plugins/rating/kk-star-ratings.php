<?php

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'BhittaniPlugin_kkStarRatings' ) ) :
	/**
	 * Conflict with kk Star Ratings: Clear the cache when a post gets rated.
	 *
	 * @since 2.5.3
	 *
	 * @param int $post_id Post ID.
	 */
	function lionboost_clear_cache_on_kksr_rate( $post_id ) {
		lionboost_clean_post( $post_id );
	}
	add_action( 'kksr_rate', 'lionboost_clear_cache_on_kksr_rate' );
endif;
