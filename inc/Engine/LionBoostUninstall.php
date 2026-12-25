<?php

use LionBoost\Dependencies\BerlinDB\Database\Table;
use LionBoost\Engine\Preload\Database\Tables\Cache;
use LionBoost\Engine\Media\AboveTheFold\Database\Tables\AboveTheFold;
use LionBoost\Engine\Optimization\LazyRenderContent\Database\Table\LazyRenderContent;
use LionBoost\Engine\Media\PreloadFonts\Database\Table\PreloadFonts;
use LionBoost\Engine\Media\PreconnectExternalDomains\Database\Table\PreconnectExternalDomains;

/**
 * Manages the deletion of LionBoost data and files on uninstall.
 */
class LionBoostUninstall {

	/**
	 * Path to the cache folder.
	 *
	 * @var string
	 */
	private $cache_path;

	/**
	 * Path to the config folder.
	 *
	 * @var string
	 */
	private $config_path;

	/**
	 * LionBoost options.
	 *
	 * @var array
	 */
	private $options = [
		'lionboost_settings',
		'lionboost_hide_deactivation_form',
		'lionboost_last_base_url',
		'lionboost_last_option_hash',
		'lionboost_debug',
		'lionboost_diagnostics',
	];

	/**
	 * LionBoost transients.
	 *
	 * @var array
	 */
	private $transients = [
		'lionboost_notice_missing_tags',
		'lionboost_clear_cache',
		'lionboost_cloudflare_ips',
		'lionboost_cloudflare_is_api_keys_valid',
		'lionboost_preload_triggered',
		'lionboost_preload_complete',
		'lionboost_preload_complete_time',
		'lionboost_preload_errors',
		'lionboost_database_optimization_process',
		'lionboost_database_optimization_process_complete',
		'lionboost_hide_deactivation_form',
		'lionboost_preload_running',
		'lionboost_preload_as_tables_count',
		'lionboost_as_tables_count',
		'lionboost_dynamic_lists',
		'lionboost_dynamic_lists_delayjs',
		'lionboost_domain_changed',
		'lionboost_dynamic_lists_incompatible_plugins',
		'lionboost_divi_notice',
		'lionboost_mod_pagespeed_enabled',
		'lionboost_get_refreshed_fragments_cache',
		'lionboost_preload_previous_requests_durations',
		'lionboost_preload_check_duration',
		'lionboost_log_file_size_check',
	];

	/**
	 * Prefixes of LionBoost transients with dynamic suffixes.
	 *
	 * @var array
	 */
	private $transient_prefixes = [
		'lionboost_cname_valid_',
	];

	/**
	 * LionBoost scheduled events.
	 *
	 * @var array
	 */
	private $events = [
		'lionboost_purge_time_event',
		'lionboost_database_optimization_time_event',
		'lionboost_cache_dir_size_check',
		'lionboost_cron_deactivate_cloudflare_devmode',
		'lionboost_performance_hints_cleanup',
		'lionboost_update_dynamic_lists',
		'lionboost_preload_clean_rows_time_event',
		'lionboost_preload_process_pending',
		'lionboost_preload_revert_old_failed_rows',
	];

	/**
	 * LionBoost cache directories.
	 *
	 * @var array
	 */
	private $cache_dirs = [
		'lionboost',
		'min',
		'busting',
		'fonts',
		'background-css',
	];

	/**
	 * LionBoost Post MetaData Entries
	 *
	 * @var array
	 */
	private $post_meta = [
		'minify_css',
		'minify_js',
		'cdn',
		'lazyload',
		'lazyload_iframes',
		'defer_all_js',
		'delay_js',
		'lazyload_css_bg_img',
	];

	/**
	 * Tables instances
	 *
	 * @var array
	 */
	private $tables;

	/**
	 * Constructor.
	 *
	 * @param string $cache_path            Path to the cache folder.
	 * @param string $config_path           Path to the config folder.
	 * @param array  $tables Array of tables to be dropped.
	 */
	public function __construct(
		$cache_path,
		$config_path,
		$tables
	) {
		$this->cache_path  = trailingslashit( $cache_path );
		$this->config_path = $config_path;
		$this->tables      = $tables;
	}

	/**
	 * Deletes all plugin data and files on uninstall.
	 *
	 * @since 3.5.2
	 *
	 * @return void
	 */
	public function uninstall() {
		$this->delete_plugin_data();
		$this->delete_cache_files();
		$this->delete_config_files();

		foreach ( $this->tables as $table ) {
			$this->delete_table( $table );
		}
	}

	/**
	 * Deletes a table
	 *
	 * @param Table $table Table instance.
	 *
	 * @return void
	 */
	private function delete_table( $table ) {
		if ( $table->exists() ) {
			$table->uninstall();
		}

		if ( ! is_multisite() ) {
			return;
		}

		foreach ( get_sites( [ 'fields' => 'ids' ] ) as $site_id ) {
			switch_to_blog( $site_id );

			if ( $table->exists() ) {
				$table->uninstall();
			}

			restore_current_blog();
		}
	}

	/**
	 * Deletes LionBoost options, transients and events.
	 *
	 * @since 3.5.2
	 *
	 * @return void
	 */
	private function delete_plugin_data() {
		delete_site_transient( 'lionboost_github_release' );
		delete_site_transient( 'lionboost_wporg_owned' );

		// Delete all user meta related to LionBoost.
		delete_metadata( 'user', '', 'lionboost_boxes', '', true );

		// Delete all post meta related to LionBoost.
		foreach ( $this->post_meta as $post_meta ) {
			delete_post_meta_by_key( "_lionboost_exclude_{$post_meta}" );
		}

		array_walk( $this->transients, 'delete_transient' );
		array_walk( $this->transient_prefixes, [ $this, 'delete_transients_by_prefix' ] );
		array_walk( $this->options, 'delete_option' );

		foreach ( $this->events as $event ) {
			if ( ! wp_next_scheduled( $event ) ) {
				continue;
			}
			wp_clear_scheduled_hook( $event );
		}
	}

	/**
	 * Deletes all transients whose names start with the given prefix.
	 *
	 * Used for transients with a dynamic suffix (e.g. lionboost_cname_valid_<md5>).
	 *
	 * @param string $prefix Transient name prefix (without the _transient_ storage prefix).
	 * @return void
	 */
	private function delete_transients_by_prefix( string $prefix ): void {
		global $wpdb;

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
		$wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
				$wpdb->esc_like( '_transient_' . $prefix ) . '%',
				$wpdb->esc_like( '_transient_timeout_' . $prefix ) . '%'
			)
		);
	}

	/**
	 * Deletes all LionBoost cache files.
	 *
	 * @since 3.5.2
	 *
	 * @return void
	 */
	private function delete_cache_files() {
		foreach ( $this->cache_dirs as $dir ) {
			$this->delete( $this->cache_path . $dir );
		}
	}

	/**
	 * Deletes all LionBoost config files.
	 *
	 * @since 3.5.2
	 *
	 * @return void
	 */
	private function delete_config_files() {
		$this->delete( $this->config_path );
	}

	/**
	 * Recursively deletes files and directories.
	 *
	 * @since 3.5.2
	 *
	 * @param string $file Path to file or directory.
	 */
	private function delete( $file ) {
		if ( ! is_dir( $file ) ) {
			wp_delete_file( $file );
			return;
		}

		try {
			$iterator = new RecursiveIteratorIterator(
				new RecursiveDirectoryIterator( $file, FilesystemIterator::SKIP_DOTS ),
				RecursiveIteratorIterator::CHILD_FIRST
			);
		} catch ( UnexpectedValueException $e ) {
			return;
		}

		foreach ( $iterator as $item ) {
			if ( $item->isDir() ) {
				@rmdir( $item ); //phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir

				continue;
			}

			wp_delete_file( $item );
		}

		@rmdir( $file ); //phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
	}
}
