<?php

defined( 'ABSPATH' ) || exit;

global $nginx_helper;

if ( isset( $nginx_helper ) ) :
	global $nginx_purger;

	/**
	 * Clear LionBoost cache after the NGINX cache is purged from Nginx Helper.
	 *
	 * @since 3.3.0.1
	 *
	 * @return void
	 */
	function lionboost_clear_cache_after_nginx_helper_purge() {
		if ( ! isset( $_GET['nginx_helper_action'] ) ) {
			return;
		}

		if ( ! check_admin_referer( 'nginx_helper-purge_all' ) ) {
			return;
		}

		if ( 'done' !== sanitize_text_field( wp_unslash( $_GET['nginx_helper_action'] ) ) ) {
			return;
		}

		if ( ! current_user_can( 'lionboost_purge_cache' ) ) {
			return;
		}

		// Clear all caching files.
		lionboost_clean_domain();
	}
	add_action( 'admin_init', 'lionboost_clear_cache_after_nginx_helper_purge' );

	/**
	 * Clear LionBoost cache for the current page after the NGINX cache is purged from Nginx Helper.
	 *
	 * @since 3.3.0.1
	 *
	 * @return void
	 */
	function lionboost_clear_current_page_after_nginx_helper_purge() {
		if ( ! isset( $_GET['nginx_helper_action'], $_GET['_wpnonce'] ) ) {
			return;
		}

		if ( ! wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'nginx_helper-purge_all' ) ) {
			return;
		}

		if ( is_admin() ) {
			return;
		}

		if ( ! current_user_can( 'lionboost_purge_posts' ) ) {
			return;
		}

		$referer = wp_get_referer();

		if ( 0 !== strpos( $referer, 'http' ) ) {
			$parse_url = get_lionboost_parse_url( untrailingslashit( home_url() ) );
			$referer   = $parse_url['scheme'] . '://' . $parse_url['host'] . $referer;
		}

		if ( home_url( '/' ) === $referer ) {
			lionboost_clean_home();
			return;
		}

		lionboost_clean_files( $referer );
	}
	add_action( 'init', 'lionboost_clear_current_page_after_nginx_helper_purge' );

	/**
	 * Clears NGINX cache for the homepage URL when using "Purge this URL" from the admin bar on the front end
	 *
	 * @since 3.3.0.1
	 *
	 * @param string $root LionBoost root cache path.
	 * @param string $lang Current language.
	 * @return void
	 */
	function lionboost_clean_nginx_cache_home( $root = '', $lang = '' ) {
		global $nginx_purger;

		if ( ! isset( $nginx_purger ) ) {
			return;
		}

		$url = get_lionboost_i18n_home_url( $lang );

		$nginx_purger->purge_url( $url );
	}
	add_action( 'after_lionboost_clean_home', 'lionboost_clean_nginx_cache_home', 10, 2 );

	/**
	 * Clears NGINX cache for a specific URL when using "Purge this URL" from the admin bar on the front end
	 *
	 * @since 3.3.0.1
	 *
	 * @param string $url URL to purge.
	 * @return void
	 */
	function lionboost_clean_nginx_cache_url( $url ) {
		global $nginx_purger;

		if ( ! isset( $nginx_purger ) ) {
			return;
		}

		if ( ! isset( $_GET['type'], $_GET['_wpnonce'] ) || ! is_string( $_GET['type'] ) || ! is_string( $_GET['_wpnonce'] )
			|| ! current_user_can( 'lionboost_purge_cache' )
			|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'purge_cache_' . sanitize_key( wp_unslash( $_GET['type'] ) ) )
		) {
			return;
		}

		if ( false !== strpos( $url, 'index.html' ) ) {
			return;
		}

		if ( 'page' === substr( $url, -4 ) ) {
			return;
		}

		$url = str_replace( '*', '', $url );

		$nginx_purger->purge_url( $url );
	}
	add_action( 'after_lionboost_clean_file', 'lionboost_clean_nginx_cache_url' );

	/**
	 * Clean the NGINX cache using Nginx Helper after LionBoost's cache is purged.
	 *
	 * @since 3.3.0.1
	 */
	function lionboost_clean_nginx_helper_cache() {
		if ( isset( $_GET['nginx_helper_action'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			return;
		}

		do_action( 'rt_nginx_helper_purge_all' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}
	add_action( 'lionboost_after_clean_domain', 'lionboost_clean_nginx_helper_cache' );

	/**
	 * Clean the NGINX cache after the Used CSS has been generated.
	 *
	 * @since 3.12.3
	 */
	add_action( 'lionboost_rucss_after_clearing_usedcss', 'lionboost_clean_nginx_cache_url' );
	add_action( 'lionboost_saas_complete_job_status', 'lionboost_clean_nginx_helper_cache' );

endif;
