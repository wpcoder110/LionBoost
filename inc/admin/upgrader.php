<?php

defined( 'ABSPATH' ) || exit;

/**
 * Tell WP what to do when admin is loaded aka upgrader
 *
 * @since 1.0
 */
function lionboost_upgrader() {
	// Grab some infos.
	$actual_version = (string) get_lionboost_option( 'version', '' );
	// You can hook the upgrader to trigger any action when LionBoost is upgraded.
	// first install.
	if ( ! $actual_version ) {
		do_action( 'lionboost_first_install' );
	}
	// already installed but got updated.
	elseif ( LIONBOOST_VERSION !== $actual_version ) {
		do_action( 'lionboost_upgrade', LIONBOOST_VERSION, $actual_version );
	}

	// If any upgrade has been done, we flush and update version number.
	if ( did_action( 'lionboost_first_install' ) || did_action( 'lionboost_upgrade' ) ) {
		flush_lionboost_htaccess();

		$options = get_option( LIONBOOST_SLUG ); // do not use get_lionboost_option() here.

		$options += [
			'offline_mode' => 1,
			'async_css'    => 0,
		];
		if ( $actual_version && version_compare( $actual_version, '0.2.3', '<' ) ) {
			$options['secret_cache_key'] = create_lionboost_uniqid();
			$options['async_css']        = 0;
			wp_delete_file( LIONBOOST_CONFIG_PATH . 'lionboost-debug.log.html' );
		}
		unset( $options['critical_css'] );
		$options['version']          = LIONBOOST_VERSION;
		$options['previous_version'] = $actual_version;

		update_option( LIONBOOST_SLUG, $options );
	}

	$page = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if (
		'lionboost' === $page
		&&
		did_action( 'lionboost_upgrade' )
	) {
		wp_safe_redirect( esc_url_raw( admin_url( 'options-general.php?page=lionboost' ) ) );
		exit;
	}

}
add_action( 'admin_init', 'lionboost_upgrader' );

/**
 * Keeps this function up to date at each version
 *
 * @since 1.0
 */
function lionboost_first_install() {
	// Generate an random key for cache dir of user.
	$secret_cache_key = create_lionboost_uniqid();

	// Generate an random key for minify md5 filename.
	$minify_css_key = create_lionboost_uniqid();
	$minify_js_key  = create_lionboost_uniqid();

	// Create Option.
	add_option(
		lionboost_get_constant( 'LIONBOOST_SLUG' ),
		/**
		 * Filters the default lionboost options array
		 *
		 * @since 2.8
		 *
		 * @param array Array of default lionboost options
		 */
		apply_filters(
			'lionboost_first_install_options',
			[
				'offline_mode'                => 1,
				'async_css'                   => 0,
				'secret_cache_key'            => $secret_cache_key,
				'cache_mobile'                => 1,
				'do_caching_mobile_files'     => 1,
				'cache_webp'                  => 0,
				'cache_logged_user'           => 0,
				'cache_ssl'                   => 1,
				'emoji'                       => 1,
				'cache_reject_uri'            => [],
				'cache_reject_cookies'        => [],
				'cache_reject_ua'             => [],
				'cache_query_strings'         => [],
				'cache_purge_pages'           => [],
				'purge_cron_interval'         => 10,
				'purge_cron_unit'             => 'HOUR_IN_SECONDS',
				'exclude_css'                 => [],
				'exclude_js'                  => [],
				'exclude_inline_js'           => [],
				'defer_all_js'                => 0,
				'lazyload'                    => 0,
				'lazyload_iframes'            => 0,
				'lazyload_youtube'            => 0,
				'minify_css'                  => 1,
				'minify_css_key'              => $minify_css_key,
				'minify_js'                   => 1,
				'minify_js_key'               => $minify_js_key,
				'minify_concatenate_js'       => 0,
				'minify_google_fonts'         => 1,
				'manual_preload'              => 1,
				'dns_prefetch'                => 0,
				'preload_fonts'               => [],
				'database_revisions'          => 0,
				'database_auto_drafts'        => 0,
				'database_trashed_posts'      => 0,
				'database_spam_comments'      => 0,
				'database_trashed_comments'   => 0,
				'database_all_transients'     => 0,
				'database_optimize_tables'    => 0,
				'schedule_automatic_cleanup'  => 0,
				'automatic_cleanup_frequency' => 'daily',
				'cdn'                         => 0,
				'cdn_cnames'                  => [],
				'cdn_zone'                    => [],
				'cdn_reject_files'            => [],
				'do_cloudflare'               => 0,
				'cloudflare_email'            => '',
				'cloudflare_api_key'          => '',
				'cloudflare_zone_id'          => '',
				'cloudflare_devmode'          => 0,
				'cloudflare_protocol_rewrite' => 0,
				'cloudflare_auto_settings'    => 0,
				'cloudflare_old_settings'     => '',
				'control_heartbeat'           => 1,
				'heartbeat_site_behavior'     => 'reduce_periodicity',
				'heartbeat_admin_behavior'    => 'reduce_periodicity',
				'heartbeat_editor_behavior'   => 'reduce_periodicity',
				'varnish_auto_purge'          => 0,
				'analytics_enabled'           => 0,
				'sucury_waf_cache_sync'       => 0,
				'sucury_waf_api_key'          => '',
				'lb-js-tips'                 => 1,
			]
		)
	);
	lionboost_dismiss_box( 'lionboost_warning_plugin_modification' );
}
add_action( 'lionboost_first_install', 'lionboost_first_install' );

/**
 * Runs on every LionBoost update.
 *
 * Add version-specific steps here as `version_compare( $actual_version, 'x.y', '<' )`
 * blocks when a release needs one.
 *
 * @since 0.1.0
 *
 * @param string $lionboost_version Latest LionBoost version.
 * @param string $actual_version    Installed LionBoost version.
 */
function lionboost_new_upgrade( $lionboost_version, $actual_version ) {
	if ( lionboost_is_ssl_website() && 1 !== (int) get_lionboost_option( 'cache_ssl' ) ) {
		update_lionboost_option( 'cache_ssl', 1 );
	}

	// Refresh library paths in the page cache drop-in when upgrading.
	lionboost_generate_advanced_cache_file();

	// The cache and minified files may differ between versions: rebuild them.
	lionboost_generate_config_file();
	lionboost_clean_minify();
	lionboost_clean_domain();
}
add_action( 'lionboost_upgrade', 'lionboost_new_upgrade', 10, 2 );
