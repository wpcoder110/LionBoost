<?php
/**
 * Plugin Name: LionBoost
 * Plugin URI: https://github.com/wpcoder110/LionBoost
 * Description: Page caching, file optimization, lazy loading and database cleanup to make WordPress sites faster.
 * Version: 0.1.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: RedLionsTech
 * Author URI: https://redlionstech.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Text Domain: lionboost
 * Domain Path: /languages
 *
 * LionBoost is based on the open-source WP Rocket plugin by WP Media
 * (https://github.com/wp-media/wp-rocket), released under the GPLv2 or later.
 *
 * Copyright 2013-2026 WP Media
 * Copyright 2026 RedLionsTech
 */

defined( 'ABSPATH' ) || exit;

// Plugin constants.
define( 'LIONBOOST_VERSION',               '0.1.0' );
define( 'LIONBOOST_WP_VERSION',            '5.8' );
define( 'LIONBOOST_WP_VERSION_TESTED',     '7.1.5' );
define( 'LIONBOOST_PHP_VERSION',           '7.4' );
define( 'LIONBOOST_SLUG',                  'lionboost_settings' );
define( 'LIONBOOST_FILE',                  __FILE__ );
define( 'LIONBOOST_PATH',                  realpath( plugin_dir_path( LIONBOOST_FILE ) ) . '/' );
define( 'LIONBOOST_INC_PATH',              realpath( LIONBOOST_PATH . 'inc/' ) . '/' );

require_once LIONBOOST_INC_PATH . 'constants.php';

define( 'LIONBOOST_FRONT_PATH',            realpath( LIONBOOST_INC_PATH . 'front/' ) . '/' );
define( 'LIONBOOST_ADMIN_PATH',            realpath( LIONBOOST_INC_PATH . 'admin' ) . '/' );
define( 'LIONBOOST_ADMIN_UI_PATH',         realpath( LIONBOOST_ADMIN_PATH . 'ui' ) . '/' );
define( 'LIONBOOST_ADMIN_UI_MODULES_PATH', realpath( LIONBOOST_ADMIN_UI_PATH . 'modules' ) . '/' );
define( 'LIONBOOST_COMMON_PATH',           realpath( LIONBOOST_INC_PATH . 'common' ) . '/' );
define( 'LIONBOOST_FUNCTIONS_PATH',        realpath( LIONBOOST_INC_PATH . 'functions' ) . '/' );
define( 'LIONBOOST_VENDORS_PATH',          realpath( LIONBOOST_INC_PATH . 'vendors' ) . '/' );
define( 'LIONBOOST_3RD_PARTY_PATH',        realpath( LIONBOOST_INC_PATH . '3rd-party' ) . '/' );
if ( ! defined( 'LIONBOOST_CONFIG_PATH' ) ) {
	define( 'LIONBOOST_CONFIG_PATH',       WP_CONTENT_DIR . '/lionboost-config/' );
}
define( 'LIONBOOST_URL',                   plugin_dir_url( LIONBOOST_FILE ) );
define( 'LIONBOOST_INC_URL',               LIONBOOST_URL . 'inc/' );
define( 'LIONBOOST_ADMIN_URL',             LIONBOOST_INC_URL . 'admin/' );
define( 'LIONBOOST_ASSETS_URL',            LIONBOOST_URL . 'assets/' );
define( 'LIONBOOST_ASSETS_PATH',            LIONBOOST_PATH . 'assets/' );
define( 'LIONBOOST_ASSETS_JS_URL',         LIONBOOST_ASSETS_URL . 'js/' );
define( 'LIONBOOST_ASSETS_JS_PATH',         LIONBOOST_ASSETS_PATH . 'js/' );
define( 'LIONBOOST_ASSETS_CSS_URL',        LIONBOOST_ASSETS_URL . 'css/' );
define( 'LIONBOOST_ASSETS_IMG_URL',        LIONBOOST_ASSETS_URL . 'img/' );

if ( ! defined( 'LIONBOOST_CACHE_ROOT_PATH' ) ) {
	define( 'LIONBOOST_CACHE_ROOT_PATH', WP_CONTENT_DIR . '/cache/' );
}
define( 'LIONBOOST_CACHE_PATH',         LIONBOOST_CACHE_ROOT_PATH . 'lionboost/' );
define( 'LIONBOOST_MINIFY_CACHE_PATH',  LIONBOOST_CACHE_ROOT_PATH . 'min/' );
define( 'LIONBOOST_CACHE_BUSTING_PATH', LIONBOOST_CACHE_ROOT_PATH . 'busting/' );

if ( ! defined( 'LIONBOOST_CACHE_ROOT_URL' ) ) {
	define( 'LIONBOOST_CACHE_ROOT_URL', WP_CONTENT_URL . '/cache/' );
}
define( 'LIONBOOST_CACHE_URL',         LIONBOOST_CACHE_ROOT_URL . 'lionboost/' );
define( 'LIONBOOST_MINIFY_CACHE_URL',  LIONBOOST_CACHE_ROOT_URL . 'min/' );
define( 'LIONBOOST_CACHE_BUSTING_URL', LIONBOOST_CACHE_ROOT_URL . 'busting/' );

if ( ! defined( 'CHMOD_LIONBOOST_CACHE_DIRS' ) ) {
	define( 'CHMOD_LIONBOOST_CACHE_DIRS', 0755 ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
}

require LIONBOOST_INC_PATH . 'compat.php';
require LIONBOOST_INC_PATH . 'classes/class-lionboost-requirements-check.php';
require LIONBOOST_INC_PATH . 'classes/class-lionboost-conflict-check.php';

/**
 * Loads LionBoost translations
 *
 * @since 3.0
 * @author Remy Perona
 *
 * @return void
 */
function lionboost_load_textdomain() {
	load_plugin_textdomain( 'lionboost', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}
add_action( 'init', 'lionboost_load_textdomain' );

$lionboost_requirement_checks = new LionBoost_Requirements_Check(
	[
		'plugin_name'         => 'LionBoost',
		'plugin_file'         => LIONBOOST_FILE,
		'plugin_version'      => LIONBOOST_VERSION,
		'wp_version'          => LIONBOOST_WP_VERSION,
		'php_version'         => LIONBOOST_PHP_VERSION,
	]
);

if ( $lionboost_requirement_checks->check() ) {
	$lionboost_conflict_check = new LionBoost_Conflict_Check( LIONBOOST_FILE );

	if ( $lionboost_conflict_check->check() ) {
		require LIONBOOST_INC_PATH . 'main.php';
	}

	unset( $lionboost_conflict_check );
}

unset( $lionboost_requirement_checks );
