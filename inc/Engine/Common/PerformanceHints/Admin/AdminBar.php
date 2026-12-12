<?php
declare(strict_types=1);

namespace LionBoost\Engine\Common\PerformanceHints\Admin;

use WP_Admin_Bar;
use LionBoost\Abstract_Render;
use LionBoost\Engine\Admin\Settings\AdminBarMenuTrait;

class AdminBar extends Abstract_Render {
	use AdminBarMenuTrait;

	/**
	 * Array of factories
	 *
	 * @var array
	 */
	private $factories;

	/**
	 * Constructor
	 *
	 * @param array  $factories Array of factories.
	 * @param string $template_path Template path.
	 */
	public function __construct( array $factories, $template_path ) {
		parent::__construct( $template_path );

		$this->factories = $factories;
	}

	/**
	 * Add performance hints data to LionBoost admin bar menu
	 *
	 * @param WP_Admin_Bar $wp_admin_bar WP_Admin_Bar instance, passed by reference.
	 *
	 * @return void
	 */
	public function add_clear_performance_menu_item( WP_Admin_Bar $wp_admin_bar ): void {
		if ( empty( $this->factories ) ) {
			return;
		}

		$title  = __( 'Clear Priority Elements', 'lionboost' );
		$action = 'lionboost_clean_performance_hints';

		$this->add_menu_to_admin_bar(
			$wp_admin_bar,
			'clear-performance-hints',
			$title,
			$action
		);
	}

	/**
	 * Appends the "Priority elements" action to the quick actions of the Dashboard sidebar.
	 *
	 * @since 3.24.4
	 *
	 * @param array $actions Quick actions data.
	 *
	 * @return array
	 */
	public function add_clear_performance_hints_quick_action( array $actions ): array {
		if ( ! current_user_can( 'lionboost_manage_options' ) || ! $this->is_allowed() ) {
			return $actions;
		}

		$referer = rawurlencode( admin_url( 'options-general.php?page=lionboost' ) . '#dashboard' );

		$actions[] = [
			'id'           => 'lionboost_clean_performance_hints',
			'title'        => __( 'Priority elements', 'lionboost' ),
			'description'  => __( 'Reset stored optimizations related to Automatic Lazy Rendering, Critical Images, Preconnect to External Domains, and Preload Fonts.', 'lionboost' ),
			'button_label' => __( 'Reset', 'lionboost' ),
			'button_url'   => wp_nonce_url( admin_url( 'admin-post.php?action=lionboost_clean_performance_hints&_wp_http_referer=' . $referer ), 'lionboost_clean_performance_hints' ),
		];

		return $actions;
	}

	/**
	 * Checks if at least one performance hints factory is allowed.
	 *
	 * @return bool
	 */
	private function is_allowed(): bool {
		foreach ( $this->factories as $factory ) {
			if ( $factory->get_context()->is_allowed() ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Add clear performance hints URL data to LionBoost admin bar menu
	 *
	 * @param WP_Admin_Bar $wp_admin_bar WP_Admin_Bar instance, passed by reference.
	 *
	 * @return void
	 */
	public function add_clear_url_performance_hints_menu_item( WP_Admin_Bar $wp_admin_bar ) {
		global $post;

		/**
		 * Filters the lionboost `clear performance hints data of this url` option on admin bar menu.
		 *
		 * @since 3.17
		 *
		 * @param bool  $should_skip Should skip adding `clear performance hints of this url` option in admin bar.
		 * @param type  $post Post object.
		 */
		if ( wpm_apply_filters_typed( 'boolean', 'lionboost_skip_admin_bar_clean_performance_hints_option', false, $post ) ) {
			return;
		}

		$action = 'lionboost_clean_performance_hints_url';

		$title = __( 'Clear Priority Elements of this URL', 'lionboost' );

		$this->add_url_menu_item_to_admin_bar(
			$wp_admin_bar,
			'clear-performance-hints-data-url',
			$title,
			$action,
			! empty( $this->factories )
		);
	}
}
