<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\DynamicLists;

use LionBoost\Event_Management\Subscriber_Interface;

class Subscriber implements Subscriber_Interface {
	/**
	 * DynamicLists instance
	 *
	 * @var DynamicLists
	 */
	private $dynamic_lists;

	/**
	 * Instantiate the class
	 *
	 * @param DynamicLists $dynamic_lists DynamicLists instance.
	 */
	public function __construct( DynamicLists $dynamic_lists ) {
		$this->dynamic_lists = $dynamic_lists;
	}

	/**
	 * Events this subscriber listens to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [
			'lionboost_deactivation'                          => 'clear_schedule_lists_update',
			'lionboost_cache_ignored_parameters'              => 'add_cache_ignored_parameters',
			'lionboost_minify_excluded_external_js'           => 'add_minify_excluded_external_js',
			'lionboost_move_after_combine_js'                 => 'add_move_after_combine_js',
			'lionboost_excluded_inline_js_content'            => 'add_combine_js_excluded_inline',
			'lionboost_preload_exclude_urls'                  => 'add_preload_exclusions',
			'lionboost_exclude_js'                            => 'add_js_exclude_files',
			'lionboost_plugins_to_deactivate'                 => 'add_incompatible_plugins_to_deactivate',
			'lionboost_staging_list'                          => 'add_staging_exclusions',
			'lionboost_lrc_exclusions'                        => 'add_lrc_exclusions',
			'lionboost_upgrade'                            => 'update_lists_from_files',
			'lionboost_exclude_locally_host_fonts'            => 'add_media_fonts_exclusions',
		];
	}

	/**
	 * Clear the dynamic lists update cron event.
	 *
	 *  @return void
	 */
	public function clear_schedule_lists_update() {
		$this->dynamic_lists->clear_schedule_lists_update();
	}

	/**
	 * Add the cached ignored parameters to the array
	 *
	 * @param array $params Array of ignored parameters.
	 *
	 * @return array
	 */
	public function add_cache_ignored_parameters( array $params = [] ): array {
		return array_merge( $params, $this->dynamic_lists->get_cache_ignored_parameters() );
	}

	/**
	 * Add the excluded external JS patterns to the array
	 *
	 * @param array $excluded Array of excluded patterns.
	 *
	 * @return array
	 */
	public function add_minify_excluded_external_js( array $excluded = [] ): array {
		return array_merge( $excluded, $this->dynamic_lists->get_js_minify_excluded_external() );
	}

	/**
	 * Add the JS patterns to move after the combine JS file to the array
	 *
	 * @param array $excluded Array of patterns to move.
	 *
	 * @return array
	 */
	public function add_move_after_combine_js( array $excluded = [] ): array {
		return array_merge( $excluded, $this->dynamic_lists->get_js_move_after_combine() );
	}

	/**
	 * Add the excluded inline JS patterns to the array
	 *
	 * @param array $excluded Array of excluded patterns.
	 *
	 * @return array
	 */
	public function add_combine_js_excluded_inline( array $excluded = [] ): array {

		return array_merge( $excluded, $this->dynamic_lists->get_combine_js_excluded_inline() );
	}

	/**
	 * Add the preload exclusions to the array
	 *
	 * @param array $excluded Array of ignored URL regex.
	 *
	 * @return array
	 */
	public function add_preload_exclusions( array $excluded = [] ): array {
		return array_merge( $excluded, $this->dynamic_lists->get_preload_exclusions() );
	}

	/**
	 * Add the js files exclusions to the array
	 *
	 * @param array $js_files Array of files.
	 *
	 * @return array
	 */
	public function add_js_exclude_files( array $js_files = [] ): array {
		return array_merge( $js_files, $this->dynamic_lists->get_js_exclude_files() );
	}

	/**
	 * Add incompatible plugins to the array
	 *
	 * @param array $plugins Array of $plugins.
	 *
	 * @return array
	 */
	public function add_incompatible_plugins_to_deactivate( $plugins = [] ): array {
		return array_merge( (array) $plugins, $this->dynamic_lists->get_incompatible_plugins() );
	}

	/**
	 * Add the staging exclusions to the array
	 *
	 * @param array $stagings Array of staging urls.
	 *
	 * @return array
	 */
	public function add_staging_exclusions( $stagings = [] ): array {
		return array_merge( (array) $stagings, (array) $this->dynamic_lists->get_stagings() );
	}

	/**
	 * Add the LRC exclusions to the array
	 *
	 * @param array $exclusions Array of LRC exclusions.
	 *
	 * @return array
	 */
	public function add_lrc_exclusions( $exclusions ): array {
		return array_merge( (array) $exclusions, $this->dynamic_lists->get_lrc_exclusions() );
	}

	/**
	 * Update dynamic lists from JSON files.
	 *
	 * @return void
	 */
	public function update_lists_from_files() {
		$this->dynamic_lists->update_lists_from_files();
	}

	/**
	 * Add the media fonts exclusion to the array
	 *
	 * @param array $exclusions Array of Media fonts exclusions.
	 *
	 * @return array
	 */
	public function add_media_fonts_exclusions( array $exclusions ): array {
		return array_merge( (array) $exclusions, $this->dynamic_lists->get_exclude_media_fonts() );
	}

}
