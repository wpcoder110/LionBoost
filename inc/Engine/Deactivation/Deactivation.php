<?php

namespace LionBoost\Engine\Deactivation;

use LionBoost\Admin\Options;
use LionBoost\Engine\Container\IndexedDefinitionAggregate;
use LionBoost\Dependencies\League\Container\Argument\Literal\StringArgument;
use LionBoost\Dependencies\League\Container\Container;
use LionBoost\Engine\Admin\Beacon\ServiceProvider as BeaconServiceProvider;
use LionBoost\ServiceProvider\Options as OptionsServiceProvider;
use LionBoost\ThirdParty\Hostings\HostResolver;
use LionBoost\ThirdParty\Hostings\ServiceProvider as HostingsServiceProvider;

class Deactivation {
	/**
	 * Aliases in the container for each class that needs to call its deactivate method
	 *
	 * @var array
	 */
	private static $deactivators = [
		'advanced_cache',
		'capabilities_manager',
		'wp_cache',
		'cloudflare_plugin_subscriber',
	];

	/**
	 * Performs these actions during the plugin deactivation
	 *
	 * @return void
	 */
	public static function deactivate_plugin() {
		global $is_apache;

		$container = new Container( new IndexedDefinitionAggregate() );

		$container->add( 'options_api', new Options( 'lionboost_' ) );
		$container->add( 'template_path', new StringArgument( lionboost_get_constant( 'LIONBOOST_PATH', '' ) . 'views' ) );

		$container->addServiceProvider( new OptionsServiceProvider() );
		$container->addServiceProvider( new BeaconServiceProvider() );
		$container->addServiceProvider( new ServiceProvider() );
		$container->addServiceProvider( new HostingsServiceProvider() );

		$host_type = HostResolver::get_host_service();

		if ( ! empty( $host_type ) ) {
			array_unshift( self::$deactivators, $host_type );
		}

		foreach ( self::$deactivators as $deactivator ) {
			$container->get( $deactivator );
		}

		if ( ! isset( $_GET['lionboost_nonce'] ) || ! is_string( $_GET['lionboost_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['lionboost_nonce'] ) ), 'force_deactivation' ) ) {
			$causes = [];

			// .htaccess problem.
			if ( $is_apache && ! lionboost_direct_filesystem()->is_writable( get_home_path() . '.htaccess' ) ) {
				$causes[] = 'htaccess';
			}

			/**
			 * Filters the causes which can prevent the deactivation of the plugin
			 *
			 * @since 3.6.3
			 *
			 * @param array $causes An array of causes to pass to the notice.
			 */
			$causes = (array) apply_filters( 'lionboost_prevent_deactivation', $causes );

			if ( count( $causes ) ) {
				set_transient( 'lionboost_deactivation_blocked_' . get_current_user_id(), $causes );
				wp_safe_redirect( wp_get_referer() );
				die();
			}
		}

		// Delete config files.
		lionboost_delete_config_file();

		$sites_number = count( _lionboost_get_php_files_in_dir( lionboost_get_constant( 'LIONBOOST_CONFIG_PATH' ) ) );

		if ( ! $sites_number ) {
			// Delete All LionBoost rules of the .htaccess file.
			flush_lionboost_htaccess( true );
		}

		// Delete user metadata.
		lionboost_renew_box( 'preload_notice' );

		// Unschedule WP Cron events.
		wp_clear_scheduled_hook( 'lionboost_cache_dir_size_check' );

		/**
		 * LionBoost deactivation.
		 *
		 * @since 3.6.3 add $sites_count parameter.
		 * @since  3.1.5
		 *
		 * @param int $sites_number Number of LionBoost config files found.
		 */
		do_action( 'lionboost_deactivation', $sites_number );

		// Flush once, after every deactivator has had a chance to unregister
		// its rewrite rules.
		flush_rewrite_rules();
	}
}
