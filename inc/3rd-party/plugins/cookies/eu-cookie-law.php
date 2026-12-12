<?php

defined( 'ABSPATH' ) || exit;

/**
 * Compatibility with EU Cookie Law
 * https://wordpress.org/plugins/eu-cookie-law/
 *
 * @since 2.7
 */
if ( function_exists( 'eucookie_start' ) ) :
	add_filter( 'lionboost_cache_mandatory_cookies', 'lionboost_add_eu_cookie_law_mandatory_cookie' );

	/**
	 * Update .htaccess & config files when the "Activate" and "Autoblock" options are turned on
	 *
	 * @since 2.7
	 *
	 * @param Array $old_value Array of previous values.
	 * @param Array $value Array of submitted values.
	 */
	function lionboost_after_update_eu_cookie_law_options( $old_value, $value ) {
		if ( ( isset( $old_value['enabled'], $value['enabled'] ) && ( $old_value['enabled'] === $value['enabled'] ) ) && isset( $old_value['autoblock'], $value['autoblock'] ) && $old_value['autoblock'] === $value['autoblock'] ) {
			return;
		}

		// Update the LionBoost rules on the .htaccess file.
		flush_lionboost_htaccess();

		// Update the config file.
		lionboost_generate_config_file();
	}
	add_action( 'update_option_peadig_eucookie', 'lionboost_after_update_eu_cookie_law_options', 10, 2 );

	// Don't add the LionBoost rewrite rules to avoid issues.
	add_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 58 );
endif;

/**
 * Add mandatory cookie when we activate the plugin
 *
 * @since 2.7
 */
function lionboost_activate_eu_cookie_law() {
	add_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 58 );
	add_filter( 'lionboost_cache_mandatory_cookies', 'lionboost_add_eu_cookie_law_mandatory_cookie' );

	// Update the LionBoost rules on the .htaccess file.
	flush_lionboost_htaccess();

	// Regenerate the config file.
	lionboost_generate_config_file();
}
add_action( 'activate_eu-cookie-law/eu-cookie-law.php', 'lionboost_activate_eu_cookie_law', 11 );

/**
 * Remove mandatory cookie when we deactivate the plugin
 *
 * @since 2.7
 */
function lionboost_deactivate_eu_cookie_law() {
	remove_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 58 );
	remove_filter( 'lionboost_cache_mandatory_cookies', 'lionboost_add_eu_cookie_law_mandatory_cookie' );

	// Update the LionBoost rules on the .htaccess file.
	flush_lionboost_htaccess();

	// Regenerate the config file.
	lionboost_generate_config_file();
}
add_action( 'deactivate_eu-cookie-law/eu-cookie-law.php', 'lionboost_deactivate_eu_cookie_law', 11 );

/**
 * Add the EU Cookie Law to the list of mandatory cookies before generating caching files.
 *
 * @since 2.7
 *
 * @param Array $cookies Array of mandatory cookies.
 * @return Array Updated array of mandatory cookies
 */
function lionboost_add_eu_cookie_law_mandatory_cookie( $cookies ) {
	$options = get_option( 'peadig_eucookie' );

	if ( ! empty( $options['enabled'] ) && ! empty( $options['autoblock'] ) ) {
		$cookies['eu-cookie-law'] = 'euCookie';
	}

	return $cookies;
}
