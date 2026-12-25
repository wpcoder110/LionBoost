<?php
declare(strict_types=1);

namespace LionBoost\Engine\Common\PerformanceHints\Frontend;

use LionBoost\Admin\Options_Data;
use WP_Filesystem_Direct;
use LionBoost\Engine\Common\Utils;

class Processor {

	/**
	 * Array of Factories.
	 *
	 * @var array
	 */
	private $factories;

	/**
	 * Options instance
	 *
	 * @var Options_Data
	 */
	private $options;

	/**
	 * WordPress filesystem.
	 *
	 * @var WP_Filesystem_Direct
	 */
	protected $filesystem;

	/**
	 * Hosts the current page loads resources from.
	 *
	 * @var PageHosts
	 */
	private $page_hosts;

	/**
	 * Instantiate the class
	 *
	 * @param array                     $factories Array of factories.
	 * @param Options_Data              $options Options instance.
	 * @param PageHosts                 $page_hosts Hosts the current page loads resources from.
	 * @param WP_Filesystem_Direct|null $filesystem WordPress filesystem.
	 */
	public function __construct( array $factories, Options_Data $options, PageHosts $page_hosts, ?WP_Filesystem_Direct $filesystem = null ) {
		$this->factories  = $factories;
		$this->options    = $options;
		$this->page_hosts = $page_hosts;
		$this->filesystem = $filesystem ?: lionboost_direct_filesystem();
	}

	/**
	 * Records the hosts the page loads resources from. Stored hints are only output for those hosts.
	 *
	 * Called with the page HTML before any optimization rewrites it: combining or removing tags (e.g. Google Fonts)
	 * would otherwise hide hosts the page uses.
	 *
	 * @param string $html HTML content.
	 *
	 * @return void
	 */
	public function record_page_hosts( string $html ): void {
		$this->page_hosts->set_html( $html );
	}

	/**
	 * Apply Performance Hints Optimizations.
	 *
	 * @param string $html HTML content.
	 * @return string
	 */
	public function maybe_apply_optimizations( string $html ): string {
		if ( empty( $this->factories ) ) {
			return $html;
		}

		if ( is_user_logged_in() && $this->options->get( 'cache_logged_user', 0 ) ) {
			return $html;
		}

		global $wp;

		$url       = untrailingslashit( home_url( add_query_arg( [], $wp->request ) ) );
		$is_mobile = $this->is_mobile();

		foreach ( $this->factories as $factory ) {
			$row = $factory->queries()->get_row( $url, $is_mobile );
			if ( ! empty( $row ) ) {
				$html = $factory->get_frontend_controller()->optimize( $html, $row );
			}
		}
		return $html;
	}

	/** Only request a local beacon while a public page still needs measurements. */
	public function enqueue_beacon(): void {
		if ( ! $this->factories || is_user_logged_in() || is_404() || is_search() || is_feed() || is_preview()
			|| lionboost_bypass() || Utils::is_inspector_visit() || lionboost_get_constant( 'DONOTLIONBOOSTOPTIMIZE' ) ) {
			return;
		}

		global $wp;
		$url       = untrailingslashit( home_url( add_query_arg( [], $wp->request ) ) );
		$is_mobile = $this->is_mobile();
		$missing   = false;
		foreach ( $this->factories as $factory ) {
			if ( ! $factory->queries()->get_row( $url, $is_mobile ) ) {
				$missing = true;
				break;
			}
		}
		if ( ! $missing ) {
			return;
		}

		$min = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		if ( ! $this->filesystem->exists( lionboost_get_constant( 'LIONBOOST_ASSETS_JS_PATH' ) . 'lb-beacon' . $min . '.js' ) ) {
			return;
		}

		$default_width_threshold  = $is_mobile ? 393 : 1600;
		$default_height_threshold = $is_mobile ? 830 : 700;
		/**
		 * Filters the width threshold for the beacon.
		 *
		 * @param int    $width_threshold The width threshold. Default is 393 for mobile and 1920 for others.
		 * @param bool   $is_mobile       True if the current device is mobile, false otherwise.
		 * @param string $url             The current URL.
		 *
		 * @return int The filtered width threshold.
		 */
		$width_threshold = lionboost_apply_filter_and_deprecated(
			'lionboost_performance_hints_optimization_width_threshold',
			[ $default_width_threshold, $is_mobile, $url ],
			'3.16.4',
			'lionboost_lcp_width_threshold'
		);

		/**
		 * Filters the height threshold for the beacon.
		 *
		 * @param int    $height_threshold The height threshold. Default is 830 for mobile and 1080 for others.
		 * @param bool   $is_mobile        True if the current device is mobile, false otherwise.
		 * @param string $url              The current URL.
		 *
		 * @return int The filtered height threshold.
		 */
		$height_threshold = lionboost_apply_filter_and_deprecated(
			'lionboost_performance_hints_optimization_height_threshold',
			[ $default_height_threshold, $is_mobile, $url ],
			'3.16.4',
			'lionboost_lcp_height_threshold'
		);

		if ( ! is_int( $width_threshold ) ) {
			$width_threshold = $default_width_threshold;
		}

		if ( ! is_int( $height_threshold ) ) {
			$height_threshold = $default_height_threshold;
		}

		$default_delay = 500;

		/**
		 * Filters the delay before the beacon is triggered.
		 *
		 * @param int $delay The delay in milliseconds. Default is 500.
		 */
		$delay = lionboost_apply_filter_and_deprecated(
			'lionboost_performance_hints_optimization_delay',
			[ $default_delay ],
			'3.16.4',
			'lionboost_lcp_delay'
		);

		if ( ! is_int( $delay ) ) {
			$delay = $default_delay;
		}

		$data = [
			'offline'          => lionboost_offline(),
			'ajax_url'         => admin_url( 'admin-ajax.php' ),
			'nonce'            => wp_create_nonce( 'lionboost_beacon' ),
			'url'              => $url,
			'is_mobile'        => $is_mobile,
			'width_threshold'  => $width_threshold,
			'height_threshold' => $height_threshold,
			'delay'            => $delay,
			'debug'            => lionboost_get_constant( 'LIONBOOST_DEBUG' ),
			'status'           => [],
		];

		foreach ( $this->factories as $factory ) {
			$data = $factory->get_frontend_controller()->add_custom_data( $data );
		}

		$script_url = lionboost_get_constant( 'LIONBOOST_ASSETS_JS_URL' ) . 'lb-beacon' . $min . '.js';
		wp_enqueue_script( 'lionboost-beacon', $script_url, [], LIONBOOST_VERSION, [ 'strategy' => 'defer', 'in_footer' => true ] );
		wp_add_inline_script( 'lionboost-beacon', 'var lionboost_beacon_data = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
	}

	/**
	 * Determines if the page is mobile and separate cache for mobile files is enabled.
	 *
	 * @return bool
	 */
	private function is_mobile(): bool {
		return $this->options->get( 'cache_mobile', 0 )
			&& $this->options->get( 'do_caching_mobile_files', 0 )
			&& wp_is_mobile();
	}
}
