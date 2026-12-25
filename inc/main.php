<?php

use LionBoost\Addon\Cloudflare\Cloudflare;
use LionBoost\Engine\Container\IndexedDefinitionAggregate;
use LionBoost\Dependencies\League\Container\Container;
use LionBoost\Plugin;

defined( 'ABSPATH' ) || exit;

// Composer autoload.
if ( file_exists( LIONBOOST_PATH . 'vendor/autoload.php' ) ) {
	require LIONBOOST_PATH . 'vendor/autoload.php';
}

require_once LIONBOOST_FUNCTIONS_PATH . 'files.php';

require_once LIONBOOST_FUNCTIONS_PATH . 'network.php';
lionboost_register_network_policy();

// lionboost-github-updater:start (removed from the WordPress.org build).
if (
	! lionboost_offline() &&
	class_exists( 'LionBoost\\Engine\\GitHubUpdater\\Updater' )
	&& ! ( defined( 'LIONBOOST_DISABLE_GITHUB_UPDATER' ) && LIONBOOST_DISABLE_GITHUB_UPDATER )
) {
	( new LionBoost\Engine\GitHubUpdater\Updater( LIONBOOST_FILE, LIONBOOST_VERSION ) )->init();
}
// lionboost-github-updater:end

Cloudflare::fix_cf_flexible_ssl();

$lionboost_scheduler = LIONBOOST_PATH . 'vendor/woocommerce/action-scheduler/action-scheduler.php';
require_once is_file( $lionboost_scheduler ) ? $lionboost_scheduler : LIONBOOST_INC_PATH . 'Dependencies/ActionScheduler/action-scheduler.php';
unset( $lionboost_scheduler );

/**
 * Tell WP what to do when plugin is loaded.
 *
 * @since 1.0
 */
function lionboost_init() {
	// Nothing to do if autosave.
	if ( defined( 'DOING_AUTOSAVE' ) ) {
		return;
	}

	/**
	 * Fires when LionBoost starts to load.
	 */
	do_action( 'lionboost_before_load' );

	// Call defines and functions.
	require_once LIONBOOST_FUNCTIONS_PATH . 'options.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'critical-css.php';
	add_action( 'wp_enqueue_scripts', 'lionboost_enqueue_critical_css', 1 );

	// Last constants.
	if ( ! defined( 'LIONBOOST_PLUGIN_NAME' ) ) {
		define( 'LIONBOOST_PLUGIN_NAME', 'LionBoost' );
	}
	if ( ! defined( 'LIONBOOST_PLUGIN_SLUG' ) ) {
		define( 'LIONBOOST_PLUGIN_SLUG', sanitize_key( LIONBOOST_PLUGIN_NAME ) );
	}

	require_once __DIR__ . '/API/bypass.php';

	$lionboost = new Plugin(
		LIONBOOST_PATH . 'views',
		new Container( new IndexedDefinitionAggregate() )
	);
	$lionboost->load();

	// Call defines and functions.
	require_once LIONBOOST_FUNCTIONS_PATH . 'api.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'posts.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'admin.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'formatting.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'i18n.php';
	require_once LIONBOOST_FUNCTIONS_PATH . 'htaccess.php';
	require LIONBOOST_3RD_PARTY_PATH . '3rd-party.php';
	require LIONBOOST_COMMON_PATH . 'admin-bar.php';

	require LIONBOOST_COMMON_PATH . 'purge.php';

	if ( is_multisite() && defined( 'SUNRISE' ) && SUNRISE === 'on' && function_exists( 'domain_mapping_siteurl' ) ) {
		require_once __DIR__ . '/domain-mapping.php';
	}
	require LIONBOOST_ADMIN_PATH . 'options.php';

	if ( is_admin() ) {
		require LIONBOOST_ADMIN_PATH . 'upgrader.php';
		require LIONBOOST_ADMIN_PATH . 'admin.php';
		require LIONBOOST_ADMIN_UI_PATH . 'enqueue.php';
		require LIONBOOST_ADMIN_UI_PATH . 'notices.php';
		require LIONBOOST_ADMIN_UI_PATH . 'meta-boxes.php';
	} else {
		require LIONBOOST_FRONT_PATH . 'cookie.php';
		require LIONBOOST_FRONT_PATH . 'dns-prefetch.php';
	}

	// You can hook this to trigger any action when LionBoost is correctly loaded, so, not in AUTOSAVE mode.
	/**
	 * Fires when LionBoost is correctly loaded
	 *
	 * @since 1.0
	 */
	do_action( 'lionboost_loaded' );
}
add_action( 'plugins_loaded', 'lionboost_init' );

register_deactivation_hook( LIONBOOST_FILE, [ 'LionBoost\Engine\Deactivation\Deactivation', 'deactivate_plugin' ] );
register_activation_hook( LIONBOOST_FILE, [ 'LionBoost\Engine\Activation\Activation', 'activate_plugin' ] );
