<?php
/**
 * Compatibility with GDPR by Trew Knowledge
 *
 * @link https://github.com/trewknowledge/GDPR/
 * @link https://wordpress.org/plugins/gdpr/
 */

defined( 'ABSPATH' ) || exit;

if ( class_exists( 'GDPR' ) ) {
	add_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 60 );
	// Create cache version based on value set in gdpr[] cookies.
	add_filter( 'lionboost_cache_dynamic_cookies', 'lionboost_get_gdpr_dynamic_cookies' );
}

/**
 * Return the cookie names set by GDPR plugin
 *
 * @since 3.1.4
 * @author jorditarrida
 *
 * @param array $cookies array List of dynamic cookies.
 * @return array List of dynamic cookies with the GDPR cookie appended
 */
function lionboost_get_gdpr_mandatory_cookies( $cookies ) {
	$cookies[] = 'allowed_cookies';
	$cookies[] = 'consent_types';
	return $cookies;
}

/**
 * Return the cookie names set by GDPR plugin
 *
 * @since 3.1.4
 * @author jorditarrida
 *
 * @param array $cookies array List of dynamic cookies.
 * @return array List of dynamic cookies with the GDPR cookie appended
 */
function lionboost_get_gdpr_dynamic_cookies( $cookies ) {
	$cookies['gdpr'] = [
		'allowed_cookies',
		'consent_types',
	];
	return $cookies;
}

/**
 * Add dynamic cookie when GDPR plugin is activated
 *
 * @since 3.1.4
 * @author jorditarrida
 */
function lionboost_add_gdpr_mandatory_cookies() {
	add_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 60 );

	// Create cache version based on value set in GDPR cookies.
	add_filter( 'lionboost_cache_dynamic_cookies', 'lionboost_get_gdpr_dynamic_cookies' );
	// Update the LionBoost rules on the .htaccess file.
	flush_lionboost_htaccess();
	// Regenerate the config file.
	lionboost_generate_config_file();
	// Clear LionBoost cache.
	lionboost_clean_domain();
}
add_action( 'activate_gdpr/gdpr.php', 'lionboost_add_gdpr_mandatory_cookies', 11 );

/**
 * Remove dynamic cookie when GDPR plugin is deactivated.
 *
 * @since 3.1.4
 * @author jorditarrida
 */
function lionboost_remove_gdpr_mandatory_cookies() {
	remove_filter( 'lionboost_htaccess_mod_rewrite', '__return_false', 60 );

	// Delete the dynamic cookie filter.
	remove_filter( 'lionboost_cache_dynamic_cookies', 'lionboost_get_gdpr_dynamic_cookies' );
	// Update the LionBoost rules on the .htaccess file.
	flush_lionboost_htaccess();
	// Regenerate the config file.
	lionboost_generate_config_file();
	// Clear LionBoost cache.
	lionboost_clean_domain();
}
add_action( 'deactivate_gdpr/gdpr.php', 'lionboost_remove_gdpr_mandatory_cookies', 11 );
