<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\DynamicLists;

use LionBoost\Abstract_Render;
use LionBoost\Engine\Admin\Beacon\Beacon;

class DynamicLists extends Abstract_Render {

	/**
	 * Providers array.
	 * Array of objects with the key data_manager.
	 *
	 * @var array
	 */
	private $providers;

	/**
	 * Beacon instance
	 *
	 * @var Beacon
	 */
	private $beacon;

	/**
	 * Instantiate the class.
	 *
	 * @param array  $providers Lists providers.
	 * @param string $template_path Path to views.
	 * @param Beacon $beacon        Beacon instance.
	 */
	public function __construct( array $providers, $template_path, Beacon $beacon ) {
		parent::__construct( $template_path );

		$this->providers = $providers;
		$this->beacon    = $beacon;
	}

	/**
	 * Clear the dynamic lists update event scheduled by older versions.
	 *
	 * @return void
	 */
	public function clear_schedule_lists_update() {
		wp_clear_scheduled_hook( 'lionboost_update_dynamic_lists' );
	}

	/**
	 * Get the cached ignored parameters
	 *
	 * @return array
	 */
	public function get_cache_ignored_parameters(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->cache_ignored_parameters ) ? array_flip( $lists->cache_ignored_parameters ) : [];
	}

	/**
	 * Get the JS minify excluded external paths
	 *
	 * @return array
	 */
	public function get_js_minify_excluded_external(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->js_minify_external ) ? $lists->js_minify_external : [];
	}

	/**
	 * Get the patterns to move after the combine JS file
	 *
	 * @return array
	 */
	public function get_js_move_after_combine(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->js_move_after_combine ) ? $lists->js_move_after_combine : [];
	}

	/**
	 * Get the inline JS excluded from combine JS
	 *
	 * @return array
	 */
	public function get_combine_js_excluded_inline(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->js_excluded_inline ) ? $lists->js_excluded_inline : [];
	}

	/**
	 * Get the preload exclusions
	 *
	 * @return array
	 */
	public function get_preload_exclusions(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->preload_exclusions ) ? $lists->preload_exclusions : [];
	}

	/**
	 * Get Delay JS dynamic list.
	 *
	 * @return object
	 */
	public function get_delayjs_list() {
		return $this->providers['delayjslists']->data_manager->get_lists();
	}

	/**
	 * Get the JS minify excluded files
	 *
	 * @return array
	 */
	public function get_js_exclude_files(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->exclude_js_files ) ? $lists->exclude_js_files : [];
	}

	/**
	 * Get the incompatible plugins list
	 *
	 * @return array
	 */
	public function get_incompatible_plugins() {
		$lists = $this->providers['incompatible_plugins']->data_manager->get_plugins_list();

		return isset( $lists ) ? $lists : [];
	}

	/**
	 * Get the staging list
	 *
	 * @return array
	 */
	public function get_stagings(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return isset( $lists->staging_domains ) ? $lists->staging_domains : [];
	}

	/**
	 * Get the JS minify excluded templates
	 *
	 * @return array
	 */
	public function get_exclude_js_templates(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return $lists->exclude_js_template ?? [];
	}

	/**
	 * Get the lazy rendered exclusions.
	 *
	 * @return array
	 */
	public function get_lrc_exclusions(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return $lists->lazy_rendering_exclusions ?? [];
	}

	/**
	 * Updates the lists from JSON files
	 *
	 * @return void
	 */
	public function update_lists_from_files() {
		foreach ( $this->providers as $provider ) {
			$provider->data_manager->remove_lists_cache();
			$provider->data_manager->get_lists();
		}

		$this->clear_schedule_lists_update();
	}

	/**
	 * Get the host fonts excluded templates
	 *
	 * @return array
	 */
	public function get_exclude_media_fonts(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return $lists->host_fonts ?? [];
	}

	/**
	 * Get the external font exclusions
	 *
	 * @since 3.19.1
	 * @return array
	 */
	public function get_external_font_exclusions(): array {
		$lists = $this->providers['defaultlists']->data_manager->get_lists();

		return $lists->external_font_exclusions ?? [];
	}

}
