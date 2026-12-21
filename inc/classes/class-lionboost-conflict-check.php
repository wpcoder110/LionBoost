<?php
defined( 'ABSPATH' ) || exit;

/**
 * Stops LionBoost from running alongside another page cache plugin.
 *
 * Two page cache plugins on one site fight over advanced-cache.php, the
 * WP_CACHE constant and the .htaccess rules, which breaks caching or the site.
 * LionBoost refuses to activate while one is present, and pauses itself if
 * the conflicting plugin is activated later.
 */
class LionBoost_Conflict_Check {
	/**
	 * Main plugin file.
	 *
	 * @var string
	 */
	private $plugin_file;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_file Main plugin file.
	 */
	public function __construct( $plugin_file ) {
		$this->plugin_file = $plugin_file;
	}

	/**
	 * Page cache plugins that cannot run next to LionBoost, keyed by plugin basename.
	 *
	 * @return array
	 */
	public function get_known_conflicts() {
		$plugins = [
			'wp-rocket/wp-rocket.php'                     => __( 'another page cache plugin', 'lionboost' ),
			'w3-total-cache/w3-total-cache.php'           => 'W3 Total Cache',
			'wp-super-cache/wp-cache.php'                 => 'WP Super Cache',
			'litespeed-cache/litespeed-cache.php'         => 'LiteSpeed Cache',
			'wp-fastest-cache/wpFastestCache.php'         => 'WP Fastest Cache',
			'cache-enabler/cache-enabler.php'             => 'Cache Enabler',
			'comet-cache/comet-cache.php'                 => 'Comet Cache',
			'hummingbird-performance/wp-hummingbird.php'  => 'Hummingbird',
			'sg-cachepress/sg-cachepress.php'             => 'Speed Optimizer',
			'breeze/breeze.php'                           => 'Breeze',
			'swift-performance/performance.php'           => 'Swift Performance',
			'swift-performance-lite/performance.php'      => 'Swift Performance Lite',
			'nitropack/main.php'                          => 'NitroPack',
			'flying-press/flying-press.php'               => 'FlyingPress',
		];

		/**
		 * Filters the page cache plugins that LionBoost refuses to run next to.
		 *
		 * @param array $plugins Plugin names keyed by plugin basename.
		 */
		$filtered = apply_filters( 'lionboost_conflicting_plugins', $plugins );

		return is_array( $filtered ) ? $filtered : $plugins;
	}

	/**
	 * Basenames of the active plugins, for this site and the network.
	 *
	 * @return array
	 */
	private function get_active_plugins() {
		$active = (array) get_option( 'active_plugins', [] );

		if ( is_multisite() ) {
			$active = array_merge( $active, array_keys( (array) get_site_option( 'active_sitewide_plugins', [] ) ) );
		}

		return array_unique( $active );
	}

	/**
	 * Detect a conflicting cache even if its folder was renamed.
	 *
	 * @return bool
	 */
	public function has_incompatible_cache() {
		if ( defined( 'WP_ROCKET_VERSION' ) ) {
			return true;
		}

		foreach ( $this->get_active_plugins() as $plugin ) {
			if ( 'wp-rocket.php' === basename( $plugin ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Names of the active plugins that conflict with LionBoost.
	 *
	 * @return array
	 */
	public function get_active_conflicts() {
		$known     = $this->get_known_conflicts();
		$active    = $this->get_active_plugins();
		$conflicts = [];

		foreach ( $known as $basename => $name ) {
			if ( in_array( $basename, $active, true ) ) {
				$conflicts[ $basename ] = $name;
			}
		}

		if ( $this->has_incompatible_cache() && ! isset( $conflicts['wp-rocket/wp-rocket.php'] ) ) {
			$conflicts['wp-rocket'] = __( 'another page cache plugin', 'lionboost' );
		}

		return $conflicts;
	}

	/**
	 * Tells if wp-content/advanced-cache.php belongs to another plugin.
	 *
	 * @return bool
	 */
	public function has_foreign_advanced_cache() {
		$file = WP_CONTENT_DIR . '/advanced-cache.php';

		if ( ! is_readable( $file ) ) {
			return false;
		}

		$content = (string) file_get_contents( $file ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents

		// An empty file or LionBoost's own file is not a conflict.
		if ( '' === trim( $content ) || false !== strpos( $content, 'LIONBOOST_ADVANCED_CACHE' ) ) {
			return false;
		}

		/**
		 * Filters whether an advanced-cache.php file from another plugin blocks activation.
		 *
		 * @param bool   $is_conflict True when the file blocks activation.
		 * @param string $file        Path to the file.
		 */
		return (bool) apply_filters( 'lionboost_foreign_advanced_cache_is_conflict', true, $file );
	}

	/**
	 * Hooks the checks. Returns false when LionBoost must not load.
	 *
	 * @return bool
	 */
	public function check() {
		register_activation_hook( $this->plugin_file, [ $this, 'on_activation' ] );

		if ( ! $this->has_incompatible_cache() ) {
			return true;
		}

		add_action( 'admin_notices', [ $this, 'paused_notice' ] );
		add_action( 'network_admin_notices', [ $this, 'paused_notice' ] );

		return false;
	}

	/**
	 * Refuses activation when a conflicting plugin or advanced-cache.php file is present.
	 *
	 * @return void
	 */
	public function on_activation() {
		$reasons   = [];
		$conflicts = $this->get_active_conflicts();

		if ( ! empty( $conflicts ) ) {
			$reasons[] = sprintf(
				// translators: %s is a list of plugin names.
				__( 'Deactivate these page cache plugins first: %s.', 'lionboost' ),
				esc_html( implode( ', ', $conflicts ) )
			);
		}

		if ( $this->has_foreign_advanced_cache() ) {
			$reasons[] = sprintf(
				// translators: %s is a file path.
				__( 'Another plugin left the file %s. Turn off that plugin\'s page cache, or delete the file if the plugin is gone.', 'lionboost' ),
				'<code>wp-content/advanced-cache.php</code>'
			);
		}

		if ( empty( $reasons ) ) {
			return;
		}

		deactivate_plugins( plugin_basename( $this->plugin_file ), true );

		$message = '<p><strong>' . esc_html__( 'LionBoost was not activated.', 'lionboost' ) . '</strong> ' . esc_html__( 'Two page cache plugins on one site overwrite each other\'s files and can break the site.', 'lionboost' ) . '</p><ul><li>' . implode( '</li><li>', $reasons ) . '</li></ul>';

		wp_die(
			wp_kses_post( $message ),
			esc_html__( 'LionBoost was not activated', 'lionboost' ),
			[ 'back_link' => true ]
		);
	}

	/**
	 * Admin notice shown while LionBoost is paused because another cache is active.
	 *
	 * @return void
	 */
	public function paused_notice() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		printf(
			'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p></div>',
			esc_html__( 'LionBoost is paused.', 'lionboost' ),
			esc_html__( 'Another page cache plugin is active. Deactivate it to resume LionBoost.', 'lionboost' )
		);
	}
}
