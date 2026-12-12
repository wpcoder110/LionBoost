<?php
declare(strict_types=1);

namespace LionBoost\ThirdParty\Plugins\PageBuilder;

use LionBoost\Admin\Options_Data;
use LionBoost\Event_Management\Subscriber_Interface;
use LionBoost\Engine\Optimization\DelayJS\HTML;
use LionBoost\ThirdParty\PluginCompatibilityInterface;

/**
 * Compatibility file for Elementor plugin
 */
class Elementor implements Subscriber_Interface, PluginCompatibilityInterface {
	/**
	 * LionBoost options.
	 *
	 * @var Options_Data
	 */
	private $options;

	/**
	 * WP_Filesystem_Direct instance.
	 *
	 * @var \WP_Filesystem_Direct
	 */
	private $filesystem;

	/**
	 * Delay JS HTML class.
	 *
	 * @var HTML
	 */
	private $delayjs_html;

	/**
	 * Constructor
	 *
	 * @param Options_Data          $options LionBoost options.
	 * @param \WP_Filesystem_Direct $filesystem The Filesystem object.
	 * @param HTML                  $delayjs_html DelayJS HTML class.
	 */
	public function __construct( Options_Data $options, $filesystem, HTML $delayjs_html ) {
		$this->options      = $options;
		$this->filesystem   = $filesystem;
		$this->delayjs_html = $delayjs_html;
	}

	/**
	 * Whether the target third-party plugin is active.
	 *
	 * @return bool
	 */
	public static function is_activated(): bool {
		return lionboost_has_constant( 'ELEMENTOR_VERSION' );
	}

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [
			'lionboost_loaded'                            => 'remove_widget_callback',
			'lionboost_exclude_css'                          => 'exclude_post_css',
			'elementor/core/files/clear_cache'            => 'clear_cache',
			'elementor/maintenance_mode/mode_changed'     => 'clear_cache',
			'update_option__elementor_global_css'         => 'clear_cache',
			'delete_option__elementor_global_css'         => 'clear_cache',
			'lionboost_buffer'                               => [ 'add_fix_animation_script', 28 ],
			'lionboost_exclude_js'                           => 'exclude_js',
			'lionboost_skip_post_row_actions'                => 'remove_lionboost_option',
			'lionboost_metabox_options_post_types'           => 'remove_lionboost_option',
			'lionboost_skip_admin_bar_cache_purge_option'    => [ 'skip_admin_bar_option', 1, 2 ],
			'lionboost_submitbox_options_post_types'         => 'remove_lionboost_option',
			'lionboost_skip_admin_bar_clear_used_css_option' => [ 'skip_admin_bar_option', 1, 2 ],
		];
	}

	/**
	 * Remove the callback to clear the cache on widget update
	 *
	 * @return void
	 */
	public function remove_widget_callback() {
		remove_filter( 'widget_update_callback', 'lionboost_widget_update_callback' );
	}

	/**
	 * Clear LionBoost caches when Elementor changes the CSS
	 *
	 * @return void
	 */
	public function clear_cache() {
		if ( ! $this->elementor_use_external_file() ) {
			return;
		}

		lionboost_clean_domain();
		lionboost_clean_minify( 'css' );
	}

	/**
	 * Checks whether elementor is set use external CSS file or not.
	 *
	 * @return bool
	 */
	private function elementor_use_external_file() {
		return 'internal' !== get_option( 'elementor_css_print_method' );
	}

	/**
	 * Add Fix Elementor Pro animations script.
	 *
	 * @since 3.9.2
	 *
	 * @param string $html HTML content.
	 *
	 * @return string HTML with Fix Elementor Pro animations script.
	 */
	public function add_fix_animation_script( $html ) {
		if ( ! $this->delayjs_html->is_allowed() ) {
			return $html;
		}
		$pattern = '/<\/body*>/i';

		/**
		 * Select the version of the JS script used for delay js.
		 *
		 * @param string $version Version of the script.
		 */
		$version = wpm_apply_filters_typesafe( 'lionboost_delay_js_version_js_script', '' );

		$path_script = lionboost_get_constant( 'LIONBOOST_PATH' ) . "assets/js/elementor-animation$version.js";

		if ( ! $this->filesystem->exists( $path_script ) ) {
			$path_script = lionboost_get_constant( 'LIONBOOST_PATH' ) . 'assets/js/elementor-animation.js';
		}

		$fix_elementor_animation_script = $this->filesystem->get_contents( $path_script );

		if ( false !== $fix_elementor_animation_script ) {
			$html = preg_replace( $pattern, "<script>{$fix_elementor_animation_script}</script>$0", $html, 1 );
		}

		return $html;
	}

	/**
	 * Excludes Elementor CSS from minify/combine
	 *
	 * @since 3.10.9
	 *
	 * @param array $excluded Array of excluded patterns.
	 *
	 * @return array
	 */
	public function exclude_post_css( $excluded ): array {
		if ( ! $this->elementor_use_external_file() ) {
			return $excluded;
		}

		$upload   = wp_get_upload_dir();
		$basepath = wp_parse_url( $upload['baseurl'], PHP_URL_PATH );

		if ( empty( $basepath ) ) {
			return $excluded;
		}

		$excluded[] = $basepath . '/elementor/css/(.*).css';

		return $excluded;
	}

	/**
	 * Excludes JS files from minify/combine JS
	 *
	 * @since 3.10.9
	 *
	 * @param array $excluded_files Array of excluded patterns.
	 *
	 * @return array
	 */
	public function exclude_js( $excluded_files ): array {
		if ( ! $this->options->get( 'minify_concatenate_js', false ) ) {
			return $excluded_files;
		}

		$excluded_files[] = '/wp-includes/js/dist/hooks(.min)?.js';

		return $excluded_files;
	}

	/**
	 * Remove lionboost metabox option from post.
	 *
	 * @param array $cpts Custom post type.
	 * @return array
	 */
	public function remove_lionboost_option( array $cpts ): array {
		if ( isset( $cpts['elementor_library'] ) ) {
			unset( $cpts['elementor_library'] );
		}

		return $cpts;
	}

	/**
	 * Remove cache or purge option from elementor template post.
	 *
	 * @param boolean $should_skip Should skip lionboost option to admin bar.
	 * @param mixed   $post Post object.
	 * @return boolean
	 */
	public function skip_admin_bar_option( bool $should_skip, $post ): bool {
		if ( null === $post ) {
			return $should_skip;
		}

		if ( 'elementor_library' === $post->post_type ) {
			return true;
		}

		return $should_skip;
	}
}
