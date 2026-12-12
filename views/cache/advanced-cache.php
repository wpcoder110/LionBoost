<?php

use LionBoost\Buffer\Cache;
use LionBoost\Buffer\Config;
use LionBoost\Buffer\Tests;

defined( 'ABSPATH' ) || exit;

define( 'LIONBOOST_ADVANCED_CACHE', true );

$lionboost_path        = '{{LIONBOOST_PATH}}';
$lionboost_config_path = '{{LIONBOOST_CONFIG_PATH}}';
$lionboost_cache_path  = '{{LIONBOOST_CACHE_PATH}}';

if (
	version_compare( phpversion(), '{{LIONBOOST_PHP_VERSION}}', '<' )
	|| ! file_exists( $lionboost_path )
	|| ! file_exists( $lionboost_config_path )
	|| ! file_exists( $lionboost_cache_path )
) {
	define( 'LIONBOOST_ADVANCED_CACHE_PROBLEM', true );
	return;
}

'{{MOBILE_CACHE}}';
if ( file_exists( '{{LIONBOOST_PATH}}inc/Dependencies/Detection/MobileDetect.php' ) && ! class_exists( 'LionBoost\Dependencies\Detection\MobileDetect' ) ) {
	include_once '{{LIONBOOST_PATH}}inc/Dependencies/Detection/MobileDetect.php';
}
'{{/MOBILE_CACHE}}';

spl_autoload_register(
	function ( $class ) use ( $lionboost_path ) { // phpcs:ignore Universal.NamingConventions.NoReservedKeywordParameterNames.classFound
		$lionboost_classes = [
			'LionBoost\\Buffer\\Abstract_Buffer' => [ $lionboost_path . 'inc/classes/Buffer/class-abstract-buffer.php' ],
			'LionBoost\\Buffer\\Cache'           => [ $lionboost_path . 'inc/classes/Buffer/class-cache.php' ],
			'LionBoost\\Buffer\\Tests'           => [ $lionboost_path . 'inc/classes/Buffer/class-tests.php' ],
			'LionBoost\\Buffer\\Config'          => [ $lionboost_path . 'inc/classes/Buffer/class-config.php' ],
			'LionBoost\\Logger\\HTMLFormatter'   => [
				$lionboost_path . 'inc/Logger/HTMLFormatter.php',
				$lionboost_path . 'inc/classes/logger/class-html-formatter.php',
			],
			'LionBoost\\Logger\\Logger'          => [
				$lionboost_path . 'inc/Logger/Logger.php',
				$lionboost_path . 'inc/classes/logger/class-logger.php',
			],
			'LionBoost\\Logger\\StreamHandler'   => [
				$lionboost_path . 'inc/Logger/StreamHandler.php',
				$lionboost_path . 'inc/classes/logger/class-stream-handler.php',
			],
			'LionBoost\\Traits\\Memoize'         => [ $lionboost_path . 'inc/classes/traits/trait-memoize.php' ],
		];

		if ( isset( $lionboost_classes[ $class ] ) ) {
			$file_options = $lionboost_classes[ $class ];
			$file         = '';

			foreach ( $file_options as $file_option ) {
				if ( file_exists( $file_option ) ) {
					$file = $file_option;
					break;
				}
			}
		} elseif ( strpos( $class, 'LionBoost\\Dependencies\\Monolog\\' ) === 0 ) {
			$class = str_replace( 'LionBoost\\Dependencies\\Monolog\\', '', $class );

			$file = $lionboost_path . 'inc/Dependencies/Monolog/' . str_replace( '\\', '/', $class ) . '.php';
			if ( ! file_exists( $file ) ) {
				$file = $lionboost_path . 'vendor/monolog/monolog/src/' . str_replace( '\\', '/', $class ) . '.php';
			}
		} elseif ( strpos( $class, 'LionBoost\\Dependencies\\Psr\\Log\\' ) === 0 ) {
			$class = str_replace( 'LionBoost\\Dependencies\\Psr\\Log\\', '', $class );

			$file = $lionboost_path . 'inc/Dependencies/Psr/Log/' . str_replace( '\\', '/', $class ) . '.php';
			if ( ! file_exists( $file ) ) {
				$file = $lionboost_path . 'vendor/psr/log/' . str_replace( '\\', '/', $class ) . '.php';
			}
		} else {
			return;
		}

		if ( file_exists( $file ) ) {
			require $file;
		}
	}
);

if ( ! class_exists( '\LionBoost\Buffer\Cache' ) ) {
	if ( ! defined( 'DONOTLIONBOOSTOPTIMIZE' ) ) {
		define( 'DONOTLIONBOOSTOPTIMIZE', true ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedConstantFound
	}
	return;
}

$lionboost_config_class = new Config(
	[
		'config_dir_path' => $lionboost_config_path,
	]
);

( new Cache(
	new Tests(
		$lionboost_config_class
	),
	$lionboost_config_class,
	[
		'cache_dir_path' => $lionboost_cache_path,
	]
) )->maybe_init_process();
