<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\DynamicLists;

use WP_Filesystem_Direct;
use StdClass;

abstract class AbstractDataManager {
	/**
	 * Filesystem instance
	 *
	 * @var WP_Filesystem_Direct
	 */
	private $filesystem;

	/**
	 * Cache ttl.
	 *
	 * @var int
	 */
	protected $cache_duration = WEEK_IN_SECONDS;

	/**
	 * Instantiate the class
	 *
	 * @param WP_Filesystem_Direct $filesystem Filesystem instance.
	 */
	public function __construct( $filesystem = null ) {
		$this->filesystem = is_null( $filesystem ) ? lionboost_direct_filesystem() : $filesystem;
	}

	/**
	 * Get cache transient name.
	 *
	 * @return string
	 */
	abstract protected function get_cache_transient_name();

	/**
	 * Get lists json filename.
	 *
	 * @return string
	 */
	abstract protected function get_json_filename();

	/**
	 * Gets the lists content.
	 *
	 * Lists are bundled with the plugin as JSON files and are never fetched
	 * from a remote server. Use the lionboost_dynamic_lists filter to change them.
	 *
	 * @return object
	 */
	public function get_lists() {
		$lists = get_transient( $this->get_cache_transient_name() );

		if ( false === $lists ) {
			$lists = json_decode( $this->get_lists_from_file() );

			if ( empty( $lists ) ) {
				$lists = new StdClass();
			} else {
				$this->set_lists_cache( $lists );
			}
		}

		/**
		 * Filters a bundled compatibility list.
		 *
		 * @param object $lists List content, decoded from the bundled JSON file.
		 * @param string $name  List file name without extension, e.g. dynamic-lists.
		 */
		$filtered = apply_filters( 'lionboost_dynamic_lists', $lists, $this->get_json_filename() );

		return is_object( $filtered ) ? $filtered : $lists;
	}

	/**
	 * Gets the path to the bundled JSON file
	 *
	 * @return string
	 */
	private function get_json_filepath(): string {
		return lionboost_get_constant( 'LIONBOOST_PATH', '' ) . $this->get_json_filename() . '.json';
	}

	/**
	 * Gets lists JSON content from the bundled file
	 *
	 * @return string
	 */
	private function get_lists_from_file(): string {
		$lists_filepath = $this->get_json_filepath();

		if ( ! $this->filesystem->exists( $lists_filepath ) ) {
			return '';
		}

		return (string) $this->filesystem->get_contents( $lists_filepath );
	}

	/**
	 * Sets transient for lists content
	 *
	 * @param object $content Lists content.
	 *
	 * @return void
	 */
	private function set_lists_cache( $content ) {
		set_transient( $this->get_cache_transient_name(), $content, $this->cache_duration );
	}

	/**
	 * Removes the lists cache, and any copy left in the config folder by older versions
	 *
	 * @return void
	 */
	public function remove_lists_cache() {
		delete_transient( $this->get_cache_transient_name() );

		$legacy_filepath = lionboost_get_constant( 'LIONBOOST_CONFIG_PATH', '' ) . $this->get_json_filename() . '.json';

		if ( ! $this->filesystem->exists( $legacy_filepath ) ) {
			return;
		}

		$this->filesystem->delete( $legacy_filepath );
	}
}
