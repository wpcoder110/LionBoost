<?php

namespace LionBoost\Tests\Integration\inc\common;

use Brain\Monkey\Functions;
use LionBoost\Tests\Integration\FilesystemTestCase;

/**
 * Test class covering ::do_admin_post_lionboost_purge_cache
 * @uses ::get_lionboost_i18n_home_url
 * @uses ::get_lionboost_option
 * @uses ::get_lionboost_parse_url
 * @uses ::lionboost_clean_cache_busting
 * @uses ::lionboost_clean_domain
 * @uses ::lionboost_clean_files
 * @uses ::lionboost_clean_home
 * @uses ::lionboost_clean_minify
 * @uses ::lionboost_clean_post
 * @uses ::lionboost_clean_term
 * @uses ::lionboost_clean_user
 * @uses ::lionboost_dismiss_box
 *
 * @group admin
 * @group Common
 * @group vfs
 * @group AdminOnly
 */
class Test_DoAdminPostLionBoostPurgeCache extends FilesystemTestCase {
	protected $path_to_test_data = '/inc/common/doAdminPostLionBoostPurgeCache.php';
	protected static $original_transients = [];
	protected static $user_id;
	protected $before_lionboost_clean_home;

	public static function wpSetUpBeforeClass( $factory ) {
		self::$original_transients = [
			'lionboost_clear_cache' => get_transient( 'lionboost_clear_cache' ),
		];

		foreach ( array_keys( self::$original_transients ) as $transient ) {
			delete_transient( $transient );
		}

		$admin = get_role( 'administrator' );
		$admin->add_cap( 'lionboost_purge_cache' );
		self::$user_id = $factory->user->create( [ 'role' => 'administrator' ] );
	}

	public static function tear_down_after_class() {
		parent::tear_down_after_class();

		foreach ( self::$original_transients as $transient => $value ) {
			set_transient( $transient, $value, HOUR_IN_SECONDS );
		}
	}

	public function set_up() {
		parent::set_up();
		add_filter( 'lionboost_clean_home_after_clean_post', [ $this, 'lionboost_clean_home_after_clean_post'] );
		add_action( 'before_lionboost_clean_home', [ $this, 'before_lionboost_clean_home'] );
	}

	public function tear_down() {
		parent::tear_down();

		foreach ( array_keys( self::$original_transients ) as $transient ) {
			delete_transient( $transient );
		}

		remove_filter( 'lionboost_clean_home_after_clean_post', [ $this, 'lionboost_clean_home_after_clean_post'] );
		remove_action( 'before_lionboost_clean_home', [ $this, 'before_lionboost_clean_home'] );
	}

	/**
	 * @dataProvider purgeTestData
	 */
	public function testShouldPurge( $_get, array $config ) {
		$this->config = $config;
		$this->before_lionboost_clean_home = false;
		wp_set_current_user( self::$user_id );

		if ( 'post' === $config['type'] ) {
			$config['post_id'] = $this->factory->post->create( $config['post_data'] );
			$_get['type']      = str_replace( '123', $config['post_id'], $_get['type'] );
			$_get['_wpnonce']  = str_replace( '123', $config['post_id'], $_get['_wpnonce'] );
		}

		foreach ( $_get as $key => $value ) {
			$_GET[ $key ] = $value;
		}

		$_GET['_wpnonce'] = wp_create_nonce( 'purge_cache_' . $_get['_wpnonce'] );
		Functions\expect( 'wp_nonce_ays' )->never();

		// Let's don't redirect or bail out.
		Functions\expect( 'wp_safe_redirect' )->once()->andReturnNull();
		Functions\expect( 'wp_die' )->once()->andReturnNull();

		do_action( 'admin_post_purge_cache' );

		$this->assertSame( 1, did_action( 'lionboost_purge_cache' ) );
		$this->assertGreaterThan( 0, did_action( 'before_lionboost_clean_post' ) );
		$this->assertSame( $config['type'], get_transient( 'lionboost_clear_cache' ) );

		if ( $this->config['lionboost_clean_home_after_clean_post'] && 'post' === $config['type'] ) {
			$this->assertTrue(  $this->before_lionboost_clean_home );
		} else {
			$this->assertFalse( $this->before_lionboost_clean_home );
		}
	}

	/**
	 * @dataProvider wontPurgeTestData
	 */
	public function testShouldNotPurge( $_get, array $config ) {
		$this->config = $config;
		foreach ( $_get as $key => $value ) {
			$_GET[ $key ] = $value;
		}

		if ( $config['current_user_can'] ) {
			wp_set_current_user( self::$user_id );
		}

		Functions\expect( 'wp_nonce_ays' )->once()->with( '' )->andReturnNull();

		if ( ! empty( $_get['_wpnonce'] ) ) {
			$_GET['_wpnonce'] = wp_create_nonce( "purge_cache_{$_get['_wpnonce']}" );
		}

		Functions\expect( 'wp_safe_redirect' )->never();
		Functions\expect( 'wp_die' )->never();

		do_action( 'admin_post_purge_cache' );

		$this->assertSame( 0, did_action( 'lionboost_purge_cache' ) );
	}

	public function purgeTestData() {
		$this->loadConfig();

		return $this->config['test_data']['purge'];
	}

	public function wontPurgeTestData() {
		$this->loadConfig();

		return $this->config['test_data']['wontpurge'];
	}

	public function lionboost_clean_home_after_clean_post() {
		return $this->config['lionboost_clean_home_after_clean_post'] ?? true;
	}

	public function before_lionboost_clean_home() {
		$this->before_lionboost_clean_home = true;
	}
}
