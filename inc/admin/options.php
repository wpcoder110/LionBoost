<?php

defined( 'ABSPATH' ) || exit;

/**
 * When our settings are saved: purge, flush, preload!
 *
 * @since 1.0
 *
 * When the settings menu is hidden, redirect on the main settings page to avoid the same thing
 * (Only when a form is sent from our options page )
 *
 * @since 2.1
 *
 * @param array $oldvalue An array of previous values for the settings.
 * @param array $value An array of submitted values for the settings.
 */
function lionboost_after_save_options( $oldvalue, $value ) {
	if ( ! is_array( $oldvalue ) || ! is_array( $value ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ( array_key_exists( 'minify_js', $oldvalue ) && array_key_exists( 'minify_js', $value ) && $oldvalue['minify_js'] !== $value['minify_js'] )
		||
		( array_key_exists( 'exclude_js', $oldvalue ) && array_key_exists( 'exclude_js', $value ) && $oldvalue['exclude_js'] !== $value['exclude_js'] )
		||
		( array_key_exists( 'cdn', $oldvalue ) && array_key_exists( 'cdn', $value ) && $oldvalue['cdn'] !== $value['cdn'] )
		||
		( array_key_exists( 'cdn_cnames', $oldvalue ) && array_key_exists( 'cdn_cnames', $value ) && $oldvalue['cdn_cnames'] !== $value['cdn_cnames'] )
	) {
		lionboost_clean_minify( 'js' );
	}

	if ( (bool) ( $value['offline_mode'] ?? true ) !== (bool) ( $oldvalue['offline_mode'] ?? true ) ) {
		lionboost_clean_minify();
		delete_site_transient( 'update_plugins' );
	}

	// Regenerate advanced-cache.php file.
	if (
		! empty( $_POST ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
		&&
		(
			(
				isset( $oldvalue['do_caching_mobile_files'] ) && ! isset( $value['do_caching_mobile_files'] )
			)
			||
			(
				! isset( $oldvalue['do_caching_mobile_files'] ) && isset( $value['do_caching_mobile_files'] )
			)
			||
			(
				isset( $oldvalue['do_caching_mobile_files'], $value['do_caching_mobile_files'] )
				&&
				$oldvalue['do_caching_mobile_files'] !== $value['do_caching_mobile_files']
			)
			||
			(
				isset( $oldvalue['cache_mobile'], $value['cache_mobile'] )
				&&
				$oldvalue['cache_mobile'] !== $value['cache_mobile']
			)
		) ) {
		lionboost_generate_advanced_cache_file();
	}

	// Update .htaccess file rules.
	flush_lionboost_htaccess();

	// Update config file.
	lionboost_generate_config_file();

	// If it's different, clean the domain.
	if ( lionboost_create_options_hash( $value ) !== lionboost_create_options_hash( $oldvalue ) ) {
		// Purge all cache files.
		lionboost_clean_domain();

		/**
		 * Fires after LionBoost options that require a cache purge have changed
		 *
		 * @since 3.11
		 *
		 * @param array $value An array of submitted values for the settings.
		 */
		do_action( 'lionboost_options_changed', $value );
	}
}
add_action( 'update_option_' . lionboost_get_constant( 'LIONBOOST_SLUG' ), 'lionboost_after_save_options', 10, 2 );

/**
 * Perform actions when settings are saved.
 *
 * @since 1.0
 *
 * @param array $newvalue An array of submitted options values.
 * @param array $oldvalue An array of previous options values.
 * @return array Updated submitted options values.
 */
function lionboost_pre_main_option( $newvalue, $oldvalue ) {
	$lionboost_settings_errors = [];

	// Make sure that fields that allow users to enter patterns are well formatted.
	$is_form_submit = isset( $_POST['option_page'], $_POST['_wpnonce'] )
		&& is_string( $_POST['option_page'] ) && is_string( $_POST['_wpnonce'] )
		&& LIONBOOST_PLUGIN_SLUG === sanitize_key( wp_unslash( $_POST['option_page'] ) )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), LIONBOOST_PLUGIN_SLUG . '-options' );
	$errors         = [];
	$pattern_labels = [
		'exclude_css'         => __( 'Excluded CSS Files', 'lionboost' ),
		'exclude_inline_js'   => __( 'Excluded Inline JavaScript', 'lionboost' ),
		'exclude_js'          => __( 'Excluded JavaScript Files', 'lionboost' ),
		'exclude_defer_js'    => __( 'Defer JavaScript Files', 'lionboost' ),
		'delay_js_exclusions' => __( 'Excluded Delay JavaScript Files', 'lionboost' ),
		'cache_reject_uri'    => __( 'Never Cache URL(s)', 'lionboost' ),
		'cache_reject_ua'     => __( 'Never Cache User Agent(s)', 'lionboost' ),
		'cache_purge_pages'   => __( 'Always Purge URL(s)', 'lionboost' ),
		'cdn_reject_files'    => __( 'Exclude files from CDN', 'lionboost' ),
	];

	// unset the *_mask value as we don't need to save them.
	unset( $newvalue['cloudflare_api_key_mask'], $newvalue['cloudflare_zone_id_mask'] );

	foreach ( $pattern_labels as $pattern_field => $label ) {
		if ( empty( $newvalue[ $pattern_field ] ) ) {
			// The field is empty.
			continue;
		}

		// Sanitize.
		$newvalue[ $pattern_field ] = lionboost_sanitize_textarea_field( $pattern_field, $newvalue[ $pattern_field ] );

		// Validate.
		$newvalue[ $pattern_field ] = array_filter(
			$newvalue[ $pattern_field ],
			function ( $excluded ) use ( $pattern_field, $label, $is_form_submit, &$errors ) {
				if ( false === @preg_match( '#' . str_replace( '#', '\#', $excluded ) . '#', 'dummy-sample' ) && $is_form_submit ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
					/* translators: 1 and 2 can be anything. */
					$errors[ $pattern_field ][] = sprintf( __( '%1$s: <em>%2$s</em>', 'lionboost' ), $label, esc_html( $excluded ) );
					return false;
				}

				return true;
			}
		);
	}

	if ( $errors ) {
		$error_message = _n( 'The following pattern is invalid and has been removed:', 'The following patterns are invalid and have been removed:', array_sum( array_map( 'count', $errors ) ), 'lionboost' );

		$error_message .= '</strong></p>'; // close out default opening tags from WP's settings_errors().

		foreach ( $errors as $error ) {
			$error_message .= '<ul><li>' . implode( '</li><li>', $error ) . '</li></ul>';
		}

		$error_message .= '<p><strong>'; // Re-open tags that WP's settings_errors() will close at end of notice box.

		$container                 = apply_filters( 'lionboost_container', [] );
		$invalid_exclusions_beacon = $container->get( 'beacon' )->get_suggest( 'invalid_exclusions' );
		$error_message            .= sprintf(
			'<a href="%1$s" rel="noopener noreferrer" target="_blank">%3$s</a>',
			$invalid_exclusions_beacon['url'],
			$invalid_exclusions_beacon['id'],
			__( 'More info', 'lionboost' )
		);

		$errors = [];

		$lionboost_settings_errors[] = [
			'setting' => 'general',
			'code'    => 'invalid_patterns',
			'message' => __( 'LionBoost: ', 'lionboost' ) . $error_message,
			'type'    => 'error',
		];
	}

	// Clear LionBoost database optimize cron if the setting has been modified.
	if (
		( ( isset( $newvalue['schedule_automatic_cleanup'], $oldvalue['schedule_automatic_cleanup'] ) && $newvalue['schedule_automatic_cleanup'] !== $oldvalue['schedule_automatic_cleanup'] ) )
		|| ( ( isset( $newvalue['automatic_cleanup_frequency'], $oldvalue['automatic_cleanup_frequency'] ) && $newvalue['automatic_cleanup_frequency'] !== $oldvalue['automatic_cleanup_frequency'] ) )
	) {
		if ( wp_next_scheduled( 'lionboost_database_optimization_time_event' ) ) {
			wp_clear_scheduled_hook( 'lionboost_database_optimization_time_event' );
		}
	}

	// Regenerate the minify key if JS files have been modified.
	// phpcs:ignore Universal.Operators.StrictComparisons.LooseNotEqual
	if (
		( isset( $newvalue['minify_js'], $oldvalue['minify_js'] ) && $newvalue['minify_js'] != $oldvalue['minify_js'] ) // phpcs:ignore Universal.Operators.StrictComparisons.LooseNotEqual
		||
		( isset( $newvalue['exclude_js'], $oldvalue['exclude_js'] ) && $newvalue['exclude_js'] !== $oldvalue['exclude_js'] )
		||
		(
			( isset( $oldvalue['cdn'] ) && ! isset( $newvalue['cdn'] ) )
			||
			( ! isset( $oldvalue['cdn'] ) && isset( $newvalue['cdn'] ) )
		)
	) {
		$newvalue['minify_js_key'] = create_lionboost_uniqid();
	}

	// Checked the SSL option if the whole website is on SSL.
	if ( lionboost_is_ssl_website() ) {
		$newvalue['cache_ssl'] = 1;
	}

	if ( ! lionboost_get_constant( 'LIONBOOST_ADVANCED_CACHE' ) ) {
		lionboost_generate_advanced_cache_file();
	}

	// Added this as an additional check to ensure there's none regression for the update in inc/main.php.
	if ( ! $is_form_submit || ! $lionboost_settings_errors ) {
		return $newvalue;
	}

	$transient_errors = get_transient( 'settings_errors' );
	if ( ! $transient_errors || ! is_array( $transient_errors ) ) {
		$transient_errors = [];
	}

	$settings_errors = array_merge( $transient_errors, $lionboost_settings_errors );

	foreach ( $settings_errors as $error ) {
		add_settings_error( $error['setting'], $error['code'], $error['message'], $error['type'] );
	}

	return $newvalue;
}

add_filter( 'pre_update_option_' . lionboost_get_constant( 'LIONBOOST_SLUG' ), 'lionboost_pre_main_option', 10, 2 );

/**
 * Auto-activate the SSL cache if the website URL is updated with https protocol
 *
 * @since 2.7
 *
 * @param array $old_value An array of previous options values.
 * @param array $value     An array of submitted options values.
 */
function lionboost_update_ssl_option_after_save_home_url( $old_value, $value ) {
	if ( $old_value === $value || get_lionboost_option( 'cache_ssl' ) ) {
		return;
	}

	$scheme = lionboost_extract_url_component( $value, PHP_URL_SCHEME );

	update_lionboost_option( 'cache_ssl', 'https' === $scheme ? 1 : 0 );
}
add_action( 'update_option_home', 'lionboost_update_ssl_option_after_save_home_url', 10, 2 );
