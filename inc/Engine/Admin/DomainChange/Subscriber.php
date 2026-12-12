<?php

namespace LionBoost\Engine\Admin\DomainChange;

use LionBoost\Engine\Admin\Beacon\Beacon;
use LionBoost\Engine\Common\Ajax\AjaxHandler;
use LionBoost\Event_Management\Subscriber_Interface;

class Subscriber implements Subscriber_Interface {

	/**
	 * Handle basic ajax operations.
	 *
	 * @var AjaxHandler
	 */
	protected $ajax_handler;

	/**
	 * Beacon instance
	 *
	 * @var Beacon
	 */
	protected $beacon;

	/**
	 * Name of the option saving the last base URL.
	 *
	 * @var string
	 */
	const LAST_BASE_URL_OPTION = 'lionboost_last_base_url';

	/**
	 * Instantiate the class.
	 *
	 * @param AjaxHandler $ajax_handler Handle basic ajax operations.
	 * @param Beacon      $beacon Beacon instance.
	 */
	public function __construct( AjaxHandler $ajax_handler, Beacon $beacon ) {
		$this->ajax_handler = $ajax_handler;
		$this->beacon       = $beacon;
	}

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @return string[]
	 */
	public static function get_subscribed_events() {

		return [
			'admin_init'                                 => 'maybe_launch_domain_changed',
			'admin_notices'                              => 'maybe_display_domain_change_notice',
			'lionboost_domain_changed'                      => 'maybe_clean_cache_domain_change',
			'lionboost_notice_args'                         => 'add_regenerate_configuration_action',
			'admin_post_lionboost_regenerate_configuration' => 'regenerate_configuration',
		];
	}

	/**
	 * Maybe launch the domain changed event.
	 *
	 * @return void
	 */
	public function maybe_launch_domain_changed() {
		if ( wp_doing_ajax() ) {
			return;
		}

		$base_url              = trailingslashit( get_option( 'home' ) );
		$base_url_encoded      = base64_encode( $base_url ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_encode
		$last_base_url_encoded = get_option( self::LAST_BASE_URL_OPTION );

		if ( ! $last_base_url_encoded ) {
			update_option( self::LAST_BASE_URL_OPTION, $base_url_encoded, true );
			return;
		}

		if ( $base_url_encoded === $last_base_url_encoded ) {
			return;
		}

		update_option( self::LAST_BASE_URL_OPTION, $base_url_encoded, true );

		$last_base_url = base64_decode( $last_base_url_encoded ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode

		set_transient( 'lionboost_domain_changed', $last_base_url_encoded, 2 * lionboost_get_constant( 'WEEK_IN_SECONDS', 604800 ) );

		/**
		 * Fires when the domain of the website has been changed.
		 *
		 * @param string $current_url current URL from the website.
		 * @param string $old_url old URL from the website.
		 */
		do_action( 'lionboost_detected_domain_changed', $base_url, $last_base_url );
	}

	/**
	 * Maybe clean cache on domain change.
	 *
	 * @return void
	 */
	public function maybe_clean_cache_domain_change() {

		$options = get_option( lionboost_get_constant( 'LIONBOOST_SLUG' ) );

		if ( ! $options ) {
			return;
		}

		/**
		 * Fires after LionBoost options that require a cache purge have changed
		 *
		 * @param array $value An array of submitted values for the settings.
		 */
		do_action( 'lionboost_domain_options_changed', $options );
	}

	/**
	 * Maybe display a notice when domain change.
	 *
	 * @return void
	 */
	public function maybe_display_domain_change_notice() {

		if ( ! current_user_can( 'lionboost_manage_options' ) ) {
			return;
		}

		$notice = get_transient( 'lionboost_domain_changed' );

		if ( ! $notice || is_multisite() ) {
			return;
		}

		$beacon = $this->beacon->get_suggest( 'domain_change' );

		$args = [
			'status'         => 'warning',
			'dismissible'    => '',
			'dismiss_button' => false,
			'message'        => sprintf(
			// translators: %1$s = <strong>, %2$s = </strong>, %3$s = <a>, %4$s = </a>.
				__( '%1$sLionBoost:%2$s We detected that the website domain has changed. The configuration files must be regenerated for the page cache and all other optimizations to work as intended. %3$sLearn More%4$s', 'lionboost' ),
				'<strong>',
				'</strong>',
				'<a href="' . esc_url( $beacon['url'] ) . '" target="_blank" rel="noopener noreferrer">',
				'</a>'
			),
			'action'         => 'regenerate_configuration',
		];

		lionboost_notice_html( $args );
	}

	/**
	 * Add mapping on notice.
	 *
	 * @param array $args Arguments from the notice.
	 *
	 * @return array
	 */
	public function add_regenerate_configuration_action( $args ) {
		if ( ! key_exists( 'action', $args ) || 'regenerate_configuration' !== $args['action'] ) {
			return $args;
		}

		$params = [
			'action' => 'lionboost_regenerate_configuration',
		];

		$args['action'] = '<a class="wp-core-ui button" href="' . add_query_arg( $params, wp_nonce_url( admin_url( 'admin-post.php' ), 'lionboost_regenerate_configuration' ) ) . '">' . __( 'Regenerate LionBoost configuration files now', 'lionboost' ) . '</a>';

		return $args;
	}

	/**
	 * Regenerate configurations.
	 *
	 * @return void
	 */
	public function regenerate_configuration() {
		if ( ! $this->ajax_handler->validate_referer(
			'lionboost_regenerate_configuration',
			'lionboost_manage_options'
			) ) {
			return;
		}

		$last_base_url_encoded = get_transient( 'lionboost_domain_changed' );

		if ( ! $last_base_url_encoded ) {
			return;
		}

		$last_base_url = base64_decode( $last_base_url_encoded ); // phpcs:ignore WordPress.PHP.DiscouragedPHPFunctions.obfuscation_base64_decode
		$base_url      = trailingslashit( get_option( 'home' ) );

		/**
		 * Fires when the domain of the website has been changed and user clicked on notice.
		 *
		 * @param string $current_url current URL from the website.
		 * @param string $old_url old URL from the website.
		 */
		do_action( 'lionboost_domain_changed', $base_url, $last_base_url );

		delete_transient( 'lionboost_domain_changed' );

		$this->ajax_handler->redirect();
	}
}
