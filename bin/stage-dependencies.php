<?php
/**
 * Package our pre-scoped libraries under vendor, preserving their source and licenses.
 * The source checkout keeps Mozart's directories for development.
 */
if ( 'cli' !== PHP_SAPI || empty( $argv[1] ) || ! chdir( $argv[1] ) || ! is_file( 'lionboost.php' ) || is_dir( '.git' ) ) {
	exit( 1 );
}
$manifest = json_decode( file_get_contents( 'composer.json' ), true, 512, JSON_THROW_ON_ERROR );
$manifest['config']['platform']['php'] = '7.4.33';
$manifest['autoload']['psr-4']['LionBoost\\Dependencies\\'] = 'vendor/lionboost/scoped/';
$manifest['autoload']['classmap'][] = 'vendor/lionboost/classmap/';
if ( ! mkdir( 'vendor/lionboost', 0755, true )
	|| ! rename( 'inc/Dependencies', 'vendor/lionboost/scoped' )
	|| ! rename( 'inc/classes/dependencies', 'vendor/lionboost/classmap' ) ) {
	throw new RuntimeException( 'Cannot stage scoped dependencies.' );
}
// Action Scheduler is a standalone upstream dependency. Install the pinned version via Composer.
$manifest['require']['woocommerce/action-scheduler'] = $manifest['require-dev']['woocommerce/action-scheduler'];
unset( $manifest['require-dev']['woocommerce/action-scheduler'] );
$manifest['extra']['installer-paths'] = [ 'vendor/{$vendor}/{$name}/' => [ 'type:wordpress-plugin' ] ];
file_put_contents( 'composer.json', json_encode( $manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR ) . "\n" );
foreach ( [ 'uninstall.php', 'views/cache/advanced-cache.php', 'THIRD-PARTY-LICENSES.md' ] as $file ) {
	$data = str_replace( [ 'inc/Dependencies/ActionScheduler', 'inc/Dependencies/', 'inc/classes/dependencies/' ], [ 'vendor/woocommerce/action-scheduler', 'vendor/lionboost/scoped/', 'vendor/lionboost/classmap/' ], file_get_contents( $file ) );
	file_put_contents( $file, $data );
}
rename( 'THIRD-PARTY-LICENSES.md', 'licenses/THIRD-PARTY-LICENSES.md' );
$file = 'licenses/THIRD-PARTY-LICENSES.md';
file_put_contents( $file, str_replace( [ '(licenses/', '(LICENSE)' ], [ '(', '(../LICENSE)' ], file_get_contents( $file ) ) );
file_put_contents( 'README.md', str_replace( '(THIRD-PARTY-LICENSES.md)', '(licenses/THIRD-PARTY-LICENSES.md)', file_get_contents( 'README.md' ) ) );
