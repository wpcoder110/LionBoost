<?php

namespace LionBoost\Engine\Capabilities;

use LionBoost\Engine\Activation\ActivationInterface;
use LionBoost\Engine\Deactivation\DeactivationInterface;
use WP_Role;

class Manager implements ActivationInterface, DeactivationInterface {
	/**
	 * List of LionBoost capabilities
	 *
	 * @var array
	 */
	private $capabilities = [
		'lionboost_manage_options',
		'lionboost_purge_cache',
		'lionboost_purge_posts',
		'lionboost_purge_terms',
		'lionboost_purge_users',
		'lionboost_purge_cloudflare_cache',
		'lionboost_purge_sucuri_cache',
		'lionboost_preload_cache',
	];

	/**
	 * Gets the LionBoost capabilities
	 *
	 * @since 3.4
	 *
	 * @return array
	 */
	private function get_capabilities() {
		return $this->capabilities;
	}

	/**
	 * Performs these actions during the plugin activation
	 *
	 * @return void
	 */
	public function activate() {
		add_action( 'lionboost_activation', [ $this, 'add_lionboost_capabilities' ] );
	}

	/**
	 * Performs these actions during the plugin deactivation
	 *
	 * @return void
	 */
	public function deactivate() {
		add_action( 'lionboost_deactivation', [ $this, 'remove_lionboost_capabilities' ] );
	}

	/**
	 * Add LionBoost capabilities to the administrator role
	 *
	 * @since 3.4
	 *
	 * @return void
	 */
	public function add_lionboost_capabilities() {
		$role = $this->get_administrator_role_object();

		if ( is_null( $role ) ) {
			return;
		}

		foreach ( $this->get_capabilities() as $cap ) {
			$role->add_cap( $cap );
		}
	}

	/**
	 * Remove LionBoost capabilities from the administrator role
	 *
	 * @since 3.4
	 *
	 * @return void
	 */
	public function remove_lionboost_capabilities() {
		$role = $this->get_administrator_role_object();

		if ( is_null( $role ) ) {
			return;
		}

		foreach ( $this->get_capabilities() as $cap ) {
			$role->remove_cap( $cap );
		}
	}

	/**
	 * Sets the capability for the options page.
	 *
	 * @since 3.4
	 *
	 * @param string $capability The capability used for the page, which is manage_options by default.
	 * @return string
	 */
	public function required_capability( $capability ) {
		return 'lionboost_manage_options';
	}

	/**
	 * Add LionBoost capabilities to User Role Editor
	 *
	 * @since 3.4
	 *
	 * @param array $caps Array of existing capabilities.
	 * @return array
	 */
	public function add_caps_to_ure( $caps ) {
		foreach ( $this->get_capabilities() as $cap ) {
			$caps[ $cap ] = [
				'custom',
				'lionboost',
			];
		}

		return $caps;
	}

	/**
	 * Add LionBoost as a group in User Role Editor
	 *
	 * @since 3.4
	 *
	 * @param array $groups Array of existing groups.
	 * @return array
	 */
	public function add_group_to_ure( $groups ) {
		$groups['lionboost'] = [
			'caption' => esc_html( 'LionBoost' ),
			'parent'  => 'custom',
			'level'   => 2,
		];

		return $groups;
	}

	/**
	 * Add LionBoost as a cap group in Members
	 */
	public function add_cap_group_to_members() {
		// @phpstan-ignore-next-line
		\members_register_cap_group(
			'lionboost',
			[
				'label'    => esc_html( 'LionBoost' ),
				'priority' => 42,
				'caps'     => $this->get_capabilities(),
			]
		);
	}

	/**
	 * Add LionBoost capabilities to Members
	 */
	public function add_caps_to_members() {
		foreach ( $this->get_capabilities() as $cap ) {
			// @phpstan-ignore-next-line
			\members_register_cap( $cap, [ 'label' => $cap ] );
		}
	}

	/**
	 * Returns the object for the administrator roll
	 *
	 * @since 3.6.3
	 *
	 * @return WP_Role|null
	 */
	private function get_administrator_role_object() {
		return get_role( 'administrator' );
	}
}
