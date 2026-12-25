<?php

namespace LionBoost\Engine\Activation;

use LionBoost\Admin\Options;
use LionBoost\Engine\Container\IndexedDefinitionAggregate;
use LionBoost\Dependencies\League\Container\Argument\Literal\StringArgument;
use LionBoost\Dependencies\League\Container\Container;
use LionBoost\Engine\Preload\Activation\ServiceProvider as PreloadActivationServiceProvider;
use LionBoost\Logger\ServiceProvider as LoggerServiceProvider;
use LionBoost\ServiceProvider\Options as OptionsServiceProvider;
use LionBoost\ThirdParty\Hostings\HostResolver;
use LionBoost\ThirdParty\Hostings\ServiceProvider as HostingsServiceProvider;
use LionBoost\Event_Management\Event_Manager;

/**
 * Plugin activation controller
 *
 * @since 3.6.3
 */
class Activation {
	/**
	 * Aliases in the container for each class that needs to call its activate method
	 *
	 * @var array
	 */
	private static $activators = [
		'advanced_cache',
		'capabilities_manager',
		'wp_cache',
		'action_scheduler_check',
		'preload_activation',
	];

	/**
	 * Performs these actions during the plugin activation
	 *
	 * @return void
	 */
	public static function activate_plugin() {
		// Must load before any service provider: the Hostings provider's boot() resolves the host, and the
		// SiteGround check uses lionboost_is_plugin_active(). lionboost_init() doesn't run on activation (#8768).
		require_once LIONBOOST_FUNCTIONS_PATH . 'options.php';

		$container     = new Container( new IndexedDefinitionAggregate() );
		$event_manager = new Event_Manager();

		$container->add( 'template_path', new StringArgument( lionboost_get_constant( 'LIONBOOST_PATH', '' ) . 'views' ) );
		$options_api = new Options( 'lionboost_' );
		$container->add( 'options_api', $options_api );
		$container->addServiceProvider( new OptionsServiceProvider() );
		$container->addServiceProvider( new PreloadActivationServiceProvider() );
		$container->addServiceProvider( new ServiceProvider() );
		$container->addServiceProvider( new HostingsServiceProvider() );
		$container->addServiceProvider( new LoggerServiceProvider() );
		$container->get( 'logger' );

		$host_type = HostResolver::get_host_service();

		if ( ! empty( $host_type ) ) {
			array_unshift( self::$activators, $host_type );
		}

		foreach ( self::$activators as $activator ) {
			$container->get( $activator );
		}

		// Last constants.
		if ( ! defined( 'LIONBOOST_PLUGIN_NAME' ) ) {
			define( 'LIONBOOST_PLUGIN_NAME', 'LionBoost' );
		}
		if ( ! defined( 'LIONBOOST_PLUGIN_SLUG' ) ) {
			define( 'LIONBOOST_PLUGIN_SLUG', sanitize_key( LIONBOOST_PLUGIN_NAME ) );
		}

		if ( defined( 'SUNRISE' ) && SUNRISE === 'on' && function_exists( 'domain_mapping_siteurl' ) ) {
			require_once LIONBOOST_INC_PATH . 'domain-mapping.php';
		}

		// options.php is required at the top of this method; see the note there (#8768).
		require_once LIONBOOST_FUNCTIONS_PATH . 'formatting.php';
		require_once LIONBOOST_FUNCTIONS_PATH . 'i18n.php';
		require_once LIONBOOST_FUNCTIONS_PATH . 'htaccess.php';
		require_once LIONBOOST_FUNCTIONS_PATH . 'api.php';
		require_once LIONBOOST_FUNCTIONS_PATH . 'admin.php';

		/**
		 * LionBoost activation.
		 *
		 * @since  3.1.5
		 */
		do_action( 'lionboost_activation' );

		// Flush once, after every activator has registered its rewrite rules.
		flush_rewrite_rules();

		// Add All LionBoost rules of the .htaccess file.
		flush_lionboost_htaccess();

		// Create the cache folders (lionboost & min).
		lionboost_init_cache_dir();

		// Create the config folder (lionboost-config).
		lionboost_init_config_dir();

		/**
		 * Fires after LionBoost is activated
		 */
		do_action( 'lionboost_after_activation' );
	}
}
