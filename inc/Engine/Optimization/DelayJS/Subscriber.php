<?php
declare(strict_types=1);

namespace LionBoost\Engine\Optimization\DelayJS;

use LionBoost\Admin\Options_Data;
use LionBoost\Event_Management\Subscriber_Interface;

class Subscriber implements Subscriber_Interface {

	/**
	 * HTML instance.
	 *
	 * @since 3.7
	 *
	 * @var HTML
	 */
	private $html;

	/**
	 * WP_Filesystem_Direct instance.
	 *
	 * @since 3.7
	 *
	 * @var \WP_Filesystem_Direct
	 */
	private $filesystem;

	/**
	 * Subscriber constructor.
	 *
	 * @param HTML                  $html HTML Instance.
	 * @param \WP_Filesystem_Direct $filesystem The Filesystem object.
	 */
	public function __construct( HTML $html, $filesystem ) {
		$this->html       = $html;
		$this->filesystem = $filesystem;
	}

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @since 3.7
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		return [
			'lionboost_buffer'    => [ 'delay_js', 26 ],
			'wp_enqueue_scripts'  => [ 'enqueue_delay_script', 1 ],
			'pre_get_lionboost_option_minify_concatenate_js' => 'maybe_disable_option',
		];
	}

	/**
	 * Modifies scripts HTML to apply delay JS attribute
	 *
	 * @since 3.7
	 *
	 * @param string $buffer_html Html for the page.
	 *
	 * @return string
	 */
	public function delay_js( $buffer_html ) {
		// If a theme omitted wp_head, its scripts must remain usable without the loader.
		if ( ! wp_script_is( 'lionboost-delay', 'done' ) || false === strpos( $buffer_html, 'lionboost-delay-js' ) ) {
			return $buffer_html;
		}
		return $this->html->delay_js( $buffer_html );
	}

	/** Load the interaction handler in the head, before scripts that it delays. */
	public function enqueue_delay_script(): void {
		if ( ! $this->html->is_allowed() ) {
			return;
		}
		$version = wpm_apply_filters_typesafe( 'lionboost_delay_js_version_js_script', '' );
		$file    = '1.2.6' === $version ? 'lazyload-scripts1.2.6.min.js' : 'lazyload-scripts.min.js';
		if ( ! $this->filesystem->exists( LIONBOOST_ASSETS_JS_PATH . $file ) ) {
			return;
		}
		wp_enqueue_script( 'lionboost-delay', LIONBOOST_ASSETS_JS_URL . $file, [], LIONBOOST_VERSION, false );
		wp_add_inline_script( 'lionboost-delay', $this->html->get_ie_fallback(), 'before' );
	}

	/**
	 * Disables defer JS if delay JS is enabled
	 *
	 * @since 3.9
	 *
	 * @param null $value Original value. Should be always null.
	 *
	 * @return null|false
	 */
	public function maybe_disable_option( $value ) {
		if ( $this->html->is_allowed() ) {
			return false;
		}

		return $value;
	}
}
