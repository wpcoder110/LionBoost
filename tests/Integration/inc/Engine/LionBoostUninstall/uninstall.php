<?php

namespace LionBoost\Tests\Integration\inc\Engine\LionBoostUninstall;

use WP_Application_Passwords;
use LionBoost\Dependencies\GroupOne\WapClient\AppPasswordGuard;
use LionBoost\Dependencies\GroupOne\WapClient\AppPasswordManager;
use LionBoostUninstall;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering LionBoostUninstall::uninstall
 *
 * @group  AdminOnly
 * @group Uninstall
 * @group vfs
 */
class Test_Uninstall extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/Engine/LionBoostUninstall/uninstall.php';

	private static $options = [
		'lionboost_settings'                => null,
		'lionboost_analytics_notice_displayed' => null,
		'lionboostcdn_user_token'              => null,
		'lionboostcdn_process'                 => null,
		'lionboost_hide_deactivation_form'  => null,
		'lionboost_last_base_url'           => null,
		'lionboost_last_option_hash'        => null,
		'lionboost_debug'                   => null,
		'lionboost_mixpanel_optin'             => null,
		'lionboost_rucss_used_css_deduped'  => null,
		'lionboost_rucss_used_css_upgrade_lock'   => null,
	];

	protected static $transients = [
		'lionboost_customer_data'                         => null,
		'lionboost_notice_missing_tags'                      => null,
		'lionboost_clear_cache'                              => null,
		'lionboost_check_key_errors'                         => null,
		'lionboost_send_analytics_data'                      => null,
		'lionboost_critical_css_generation_process_running'  => null,
		'lionboost_critical_css_generation_process_complete' => null,
		'lionboost_critical_css_generation_triggered'        => null,
		'lionboostcdn_status'                                => null,
		'lionboostcdn_pricing'                               => null,
		'lionboostcdn_purge_cache_response'                  => null,
		'lionboost_cloudflare_ips'                           => null,
		'lionboost_cloudflare_is_api_keys_valid'             => null,
		'lionboost_preload_triggered'                        => null,
		'lionboost_preload_complete'                         => null,
		'lionboost_preload_complete_time'                    => null,
		'lionboost_preload_errors'                           => null,
		'lionboost_preload_previous_requests_durations'      => null,
		'lionboost_preload_check_duration'                   => null,
		'lionboost_database_optimization_process'            => null,
		'lionboost_database_optimization_process_complete'   => null,
		'lionboost_hide_deactivation_form'                   => null,
		'lionboost_preload_running'                             => null,
		'lionboost_preload_as_tables_count'                  => null,
		'lionboost_dynamic_lists'                               => null,
		'lionboost_dynamic_lists_delayjs'                       => null,
		'lionboost_domain_changed'                           => null,
		'lionboost_rucss_errors_count'                    => null,
		'lionboost_rucss_feature_disabled'                => null,
		'lionboost_dynamic_lists_incompatible_plugins'          => null,
		'lionboost_divi_notice'                              => null,
		'lionboost_saas_processing'                          => null,
		'lionboost_mod_pagespeed_enabled'                    => null,
		'lionboost_pricing'                               => null,
		'lionboost_pricing_timeout'                       => null,
		'lionboost_pricing_timeout_active'                => null,
		'lionboost_get_refreshed_fragments_cache'            => null,
		'lb_user_information_timeout_active'             => null,
		'lb_user_information_timeout'                    => null,
		'lionboost_licence_rejected'                      => null,
		'lionboost_mixpanel_reseller_synced'                 => null,
		'lionboost_rucss_used_css_upgrade_retry'                => null,
		'lionboost_rucss_delete_duplicate_rows_lock'         => null,
	];

	private $events = [
		'lionboost_purge_time_event',
		'lionboost_database_optimization_time_event',
		'lionboost_cache_dir_size_check',
		'lionboostcdn_check_subscription_status_event',
		'lionboost_cron_deactivate_cloudflare_devmode',
		'lionboost_cron_refresh_trial_customer_data',
		'lionboost_rucss_delete_duplicate_rows',
	];

	public static function set_up_before_class() {
		parent::set_up_before_class();

		require_once LIONBOOST_PLUGIN_ROOT . '/inc/Engine/LionBoostUninstall.php';

		foreach ( self::getOptionNames() as $option_name ) {
			self::$options[ $option_name ] = get_option( $option_name );
		}
	}

	public static function tear_down_after_class() {
		foreach ( self::$options as $option_name => $value ) {
			if ( ! empty( $value ) ) {
				update_option( $option_name, $value );
			} else {
				delete_option( $option_name );
			}
		}

		parent::tear_down_after_class();
	}

	private static function getOptionNames() {
		return array_keys( self::$options );
	}

	private static function getTransientNames() {
		return array_keys( self::$transients );
	}

	public function set_up() {
		parent::set_up();

		foreach ( self::getOptionNames() as $option_name ) {
			add_option( $option_name, 'test' );
		}

		foreach ( self::getTransientNames() as $transient ) {
			set_transient( $transient, '', HOUR_IN_SECONDS );
		}

		foreach ( $this->events as $event ) {
			wp_schedule_event( time() + 3600, 'hourly', $event );
		}
	}

	public function tear_down() {
		foreach ( self::getOptionNames() as $option_name ) {
			delete_option( $option_name );
		}
		foreach ( self::getTransientNames() as $transient ) {
			delete_transient( $transient );
		}
		foreach ( $this->events as $event ) {
			wp_clear_scheduled_hook( $event );
		}

		delete_metadata( 'user', 0, 'wap_client_user_ref_lionboost', '', true );
		delete_metadata( 'user', 0, 'wap_client_user_ref_otherproduct', '', true );
		wp_clear_scheduled_hook( 'wap_client_revoke_expired_app_passwords', [ 'imagify' ] );

		remove_filter( 'wp_is_application_passwords_available', '__return_true' );
		remove_filter( 'wap_client_consent_granted', '__return_true' );

		parent::tear_down();
	}

	public function testShouldDeleteAll() {
		$cache_path          = 'vfs://public/wp-content/cache/';
		$config_path         = 'vfs://public/wp-content/lionboost-config/';
		$container           = apply_filters( 'lionboost_container', null );
		$rucss_usedcss_table = $container->get( 'rucss_usedcss_table' );
		$preload_table       = $container->get( 'preload_caches_table' );
		$atf_table           = $container->get( 'atf_table' );
		$lrc_table           = $container->get( 'lrc_table' );
		$preload_fonts_table = $container->get( 'preload_fonts_table' );
		$preconnect_table    = $container->get( 'preconnect_external_domains_table' );
		$ri_table            = $container->get( 'ri_table' );
		$lionboostcdn_table     = $container->get( 'lionboostcdn_table' );

		$tables = [
			$rucss_usedcss_table,
			$preload_table,
			$atf_table,
			$lrc_table,
			$preload_fonts_table,
			$preconnect_table,
			$ri_table,
			$lionboostcdn_table,
		];

		// Support chat permission choices, stored per user by the WAP chat library.
		// Key format checked against wap-client 2.6.0 (ChatWidget::permission_meta_key()).
		// manage-future isn't a row today: uninstall finds the keys by prefix, so a row added later is cleaned up too.
		$permission_keys = [
			'wap_client_permission_lionboost_read-plugin',
			'wap_client_permission_lionboost_manage-plugin',
			'wap_client_permission_lionboost_manage-site',
			'wap_client_permission_lionboost_manage-future',
		];
		$user_ids        = self::factory()->user->create_many( 2 );
		foreach ( $user_ids as $user_id ) {
			foreach ( $permission_keys as $key ) {
				update_user_meta( $user_id, $key, 'deny' );
			}
		}
		// Another product's choice is left alone.
		update_user_meta( $user_ids[0], 'wap_client_permission_rankmath_manage-plugin', 'allow' );

		$uninstall = new LionBoostUninstall(
			$cache_path,
			$config_path,
			$tables
		);

		$uninstall->uninstall();

		foreach ( self::getOptionNames() as $option_name ) {
			$this->assertFalse( get_option( $option_name ) );
		}

		foreach ( self::getTransientNames() as $transient ) {
			$this->assertFalse( get_transient( $transient ) );
		}

		foreach ( $this->events as $event ) {
			$this->assertFalse( wp_next_scheduled( $event ) );
		}

		foreach ( $user_ids as $user_id ) {
			foreach ( $permission_keys as $key ) {
				$this->assertSame( '', get_user_meta( $user_id, $key, true ), $key );
			}
		}
		$this->assertSame( 'allow', get_user_meta( $user_ids[0], 'wap_client_permission_rankmath_manage-plugin', true ) );

		$this->assertEmpty( $this->filesystem->getListing( $cache_path ) );
		$this->assertFalse( $this->filesystem->exists( $config_path ) );
	}

	/**
	 * Only the LionBoost chat reference is deleted; other products' references stay.
	 */
	public function testShouldDeleteOnlyTheLionBoostUserRefMeta() {
		$user_ids = self::factory()->user->create_many( 2 );

		foreach ( $user_ids as $user_id ) {
			update_user_meta( $user_id, 'wap_client_user_ref_lionboost', str_repeat( 'a', 32 ) );
			update_user_meta( $user_id, 'wap_client_user_ref_otherproduct', str_repeat( 'b', 32 ) );
		}

		foreach ( $user_ids as $user_id ) {
			$this->assertSame( str_repeat( 'a', 32 ), get_user_meta( $user_id, 'wap_client_user_ref_lionboost', true ) );
		}

		$container = apply_filters( 'lionboost_container', null );
		$uninstall = new LionBoostUninstall(
			'vfs://public/wp-content/cache/',
			'vfs://public/wp-content/lionboost-config/',
			[
				$container->get( 'rucss_usedcss_table' ),
				$container->get( 'preload_caches_table' ),
				$container->get( 'atf_table' ),
				$container->get( 'lrc_table' ),
				$container->get( 'preload_fonts_table' ),
				$container->get( 'preconnect_external_domains_table' ),
				$container->get( 'ri_table' ),
				$container->get( 'lionboostcdn_table' ),
			]
		);

		$uninstall->uninstall();

		foreach ( $user_ids as $user_id ) {
			$this->assertSame( '', get_user_meta( $user_id, 'wap_client_user_ref_lionboost', true ) );
			$this->assertSame( str_repeat( 'b', 32 ), get_user_meta( $user_id, 'wap_client_user_ref_otherproduct', true ) );
		}
	}

	/**
	 * Revokes only the AI Assistant's chat passwords and clears only its expired-password sweep.
	 */
	public function testShouldRevokeTheSupportChatPasswords() {
		add_filter( 'wp_is_application_passwords_available', '__return_true' );
		add_filter( 'wap_client_consent_granted', '__return_true' );

		$user_id = self::factory()->user->create( [ 'role' => 'administrator' ] );
		wp_set_current_user( $user_id );
		$manager = new AppPasswordManager();

		$this->assertIsString( $manager->provision( $user_id, 'lionboost', 'LionBoost AI Assistant' ) );
		$this->assertIsString( $manager->provision( $user_id, 'imagify', 'Other product' ) );
		$own = WP_Application_Passwords::create_new_application_password( $user_id, [ 'name' => 'Created by the user' ] );
		$this->assertIsArray( $own );

		$lionboost_uuid = get_user_meta( $user_id, AppPasswordGuard::build_meta_key( 'lionboost' ), true );
		$other_uuid  = get_user_meta( $user_id, AppPasswordGuard::build_meta_key( 'imagify' ), true );
		$this->assertNotFalse( wp_next_scheduled( AppPasswordManager::EXPIRED_SWEEP_EVENT, [ 'lionboost' ] ) );

		$container = apply_filters( 'lionboost_container', null );
		$uninstall = new LionBoostUninstall(
			'vfs://public/wp-content/cache/',
			'vfs://public/wp-content/lionboost-config/',
			[
				$container->get( 'rucss_usedcss_table' ),
				$container->get( 'preload_caches_table' ),
				$container->get( 'atf_table' ),
				$container->get( 'lrc_table' ),
				$container->get( 'preload_fonts_table' ),
				$container->get( 'preconnect_external_domains_table' ),
				$container->get( 'ri_table' ),
				$container->get( 'lionboostcdn_table' ),
			]
		);

		$uninstall->uninstall();

		$this->assertNull( WP_Application_Passwords::get_user_application_password( $user_id, $lionboost_uuid ) );
		$this->assertSame( '', get_user_meta( $user_id, AppPasswordGuard::build_meta_key( 'lionboost' ), true ) );
		$this->assertNotNull( WP_Application_Passwords::get_user_application_password( $user_id, $other_uuid ) );
		$this->assertNotNull( WP_Application_Passwords::get_user_application_password( $user_id, $own[1]['uuid'] ) );
		$this->assertFalse( wp_next_scheduled( AppPasswordManager::EXPIRED_SWEEP_EVENT, [ 'lionboost' ] ) );
		$this->assertNotFalse( wp_next_scheduled( AppPasswordManager::EXPIRED_SWEEP_EVENT, [ 'imagify' ] ) );
	}

	/**
	 * An error thrown by the chat library doesn't stop the rest of the uninstall.
	 */
	public function testShouldFinishTheUninstallWhenTheChatLibraryFails() {
		// The library deletes the consent user meta of every user: make that throw.
		add_filter(
			'delete_user_metadata',
			static function ( $check, $object_id, $meta_key ) {
				if ( 'wap_client_consent_lionboost' === $meta_key ) {
					throw new \RuntimeException( 'Chat library failure' );
				}

				return $check;
			},
			10,
			3
		);

		$cache_path = 'vfs://public/wp-content/cache/';
		$container  = apply_filters( 'lionboost_container', null );
		$uninstall  = new LionBoostUninstall(
			$cache_path,
			'vfs://public/wp-content/lionboost-config/',
			[
				$container->get( 'rucss_usedcss_table' ),
				$container->get( 'preload_caches_table' ),
				$container->get( 'atf_table' ),
				$container->get( 'lrc_table' ),
				$container->get( 'preload_fonts_table' ),
				$container->get( 'preconnect_external_domains_table' ),
				$container->get( 'ri_table' ),
				$container->get( 'lionboostcdn_table' ),
			]
		);

		$uninstall->uninstall();

		// Deleted by the steps that run after the chat library.
		foreach ( self::getTransientNames() as $transient ) {
			$this->assertFalse( get_transient( $transient ), $transient );
		}

		$this->assertEmpty( $this->filesystem->getListing( $cache_path ) );
	}
}
