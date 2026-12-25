<?php
namespace LionBoost\Engine\Admin\Settings;

use LionBoost\Event_Management\Subscriber_Interface;

/**
 * LionBoost settings page subscriber.
 *
 * @since 3.5.5 Moves into the new architecture.
 * @since 3.3
 */
class Subscriber implements Subscriber_Interface {
	/**
	 * Page instance
	 *
	 * @var Page
	 */
	private $page;

	/**
	 * Creates an instance of the object.
	 *
	 * @param Page $page Page instance.
	 */
	public function __construct( Page $page ) {
		$this->page = $page;
	}

	/**
	 * Return an array of events that this subscriber wants to listen to.
	 *
	 * @since  3.3
	 *
	 * @return array
	 */
	public static function get_subscribed_events() {
		$events = [
			'admin_menu'                             => 'add_admin_page',
			'admin_init'                             => [ 'configure', 20 ],
			'wp_ajax_lionboost_toggle_option'           => 'toggle_option',
			'lionboost_settings_menu_navigation'        => [
				[ 'add_menu_tools_page' ],
				[ 'add_help_links' ],
			],
			'admin_enqueue_scripts'                  => [ 'enqueue_url', 12 ],
			'lionboost_after_settings_radio_options'    => [ 'display_radio_options_sub_fields', 11 ],
			'lionboost_settings_tools_content'          => 'display_mobile_cache_option',
			'wp_ajax_lionboost_enable_mobile_cache'     => 'enable_mobile_cache',
			'wp_ajax_lionboost_dismiss_addon_card'      => 'dismiss_addon_card',
			'lionboost_dashboard_sidebar_quick_actions' => [ 'add_cache_quick_action', 10 ],
		];

		return $events;
	}

	/**
	 * Appends the "Cache files" action to the quick actions of the Dashboard sidebar.
	 *
	 * @since 3.24.4
	 *
	 * @param array $actions Quick actions data.
	 *
	 * @return array
	 */
	public function add_cache_quick_action( $actions ): array {
		return $this->page->add_cache_quick_action( (array) $actions );
	}

	/**
	 * Dismisses an add-on card of the Dashboard sidebar for the current user.
	 *
	 * @since 3.24
	 *
	 * @return void
	 */
	public function dismiss_addon_card(): void {
		$this->page->dismiss_addon_card();
	}

	/**
	 * Enqueue the URL for option exporting.
	 *
	 * @return void
	 */
	public function enqueue_url() {
		wp_localize_script(
			'lb-admin-common',
			'lionboost_option_export',
			[
				'rest_url_option_export' => rest_url( 'lionboost/v1/options/export/' ),
			]
		);
	}


	/**
	 * Adds plugin page to the Settings menu.
	 *
	 * @since 3.0
	 */
	public function add_admin_page() {
		add_options_page(
			$this->page->get_title(),
			/**
			 * Filters the menu title to display in the Settings sub-menu
			 *
			 * @since 3.7.4
			 *
			 * @param string $menu_title The text to be used for the menu.
			 * @param string $context Filter context, adminmenu or adminbar.
			 */
			wpm_apply_filters_typed( 'string', 'lionboost_menu_title', $this->page->get_title(), 'adminmenu' ),
			$this->page->get_capability(),
			$this->page->get_slug(),
			[ $this->page, 'render_page' ]
		);
	}

	/**
	 * Registers the settings, page sections, fields sections and fields.
	 *
	 * @since 3.0
	 */
	public function configure() {
		$this->page->configure();
	}

	/**
	 * Toggle sliding checkboxes option value.
	 *
	 * @since 3.0
	 */
	public function toggle_option() {
		$this->page->toggle_option();
	}

	/**
	 * Add Tools section to navigation.
	 *
	 * @since 3.0
	 *
	 * @param array $navigation Array of menu items.
	 * @return array
	 */
	public function add_menu_tools_page( $navigation ) {
		$navigation['tools'] = [
			'id'               => 'tools',
			'title'            => __( 'Tools', 'lionboost' ),
			'menu_description' => __( 'Export and import settings', 'lionboost' ),
			'group'            => 'tools',
		];

		return $navigation;
	}

	/**
	 * Adds the Documentation link to navigation.
	 *
	 * @param array $navigation Array of menu items.
	 * @return array
	 */
	public function add_help_links( $navigation ) {
		$navigation['documentation'] = [
			'id'               => 'documentation',
			'title'            => __( 'Documentation', 'lionboost' ),
			'menu_description' => __( 'Read the documentation', 'lionboost' ),
			'group'            => 'help',
			'url'              => get_lionboost_documentation_url(),
			'target'           => '_blank',
		];

		return $navigation;
	}

	/**
	 * Displays the radio option sub fields
	 *
	 * @since 3.10
	 *
	 * @param array $option_data array of option_id and sub_fields of the option.
	 *
	 * @return void
	 */
	public function display_radio_options_sub_fields( $option_data ) {
		if ( empty( $option_data['sub_fields'] ) ) {
			return;
		}
		$this->page->display_radio_options_sub_fields( $option_data['sub_fields'] );
	}

	/**
	 * Render mobile cache option.
	 *
	 * @return void
	 */
	public function display_mobile_cache_option(): void {
		$this->page->display_mobile_cache_option();
	}

	/**
	 * Callback method for the AJAX request to mobile cache.
	 *
	 * @return void
	 */
	public function enable_mobile_cache(): void {
		$this->page->enable_mobile_cache();
	}

}
