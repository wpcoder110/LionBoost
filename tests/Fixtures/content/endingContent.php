

spl_autoload_register(
	function ( $class ) use ( $lionboost_path ) { // phpcs:ignore Universal.NamingConventions.NoReservedKeywordParameterNames.classFound
		$lionboost_classes = [
			'LionBoost\\Buffer\\Abstract_Buffer' => [ $lionboost_path . 'inc/classes/Buffer/class-abstract-buffer.php' ],
			'LionBoost\\Buffer\\Cache'           => [ $lionboost_path . 'inc/classes/Buffer/class-cache.php' ],
			'LionBoost\\Buffer\\Tests'           => [ $lionboost_path . 'inc/classes/Buffer/class-tests.php' ],
			'LionBoost\\Buffer\\Config'          => [ $lionboost_path . 'inc/classes/Buffer/class-config.php' ],
			'LionBoost\\Logger\\Logger'          => [
				$lionboost_path . 'inc/Logger/Logger.php',
				$lionboost_path . 'inc/classes/logger/class-logger.php',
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
