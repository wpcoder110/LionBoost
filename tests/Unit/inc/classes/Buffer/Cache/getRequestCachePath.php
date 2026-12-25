<?php

namespace LionBoost\Tests\Unit\inc\classes\Buffer\Cache;

use Mockery;
use LionBoost\Buffer\Cache;
use LionBoost\Buffer\Config;
use LionBoost\Buffer\Tests;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Buffer\Cache::get_request_cache_path
 *
 * @group Buffer
 */
class Test_GetRequestCachePath extends TestCase {

	const HOST         = 'example.org';
	const REQUEST_URI   = '/some-page/';
	const CACHE_DIR     = '/tmp/lionboost-cache/';

	protected $config_mock;
	protected $tests_mock;
	protected $cache;

	public function setUp(): void {
		parent::setUp();

		$this->config_mock = Mockery::mock( Config::class );
		$this->tests_mock  = Mockery::mock( Tests::class );

		$this->config_mock->shouldReceive( 'get_host' )->andReturn( self::HOST );
		$this->config_mock->shouldReceive( 'get_config' )->with( 'url_no_dots' )->andReturn( 0 );

		$this->tests_mock->shouldReceive( 'get_clean_request_uri' )->andReturn( self::REQUEST_URI );

		$this->cache = new Cache(
			$this->tests_mock,
			$this->config_mock,
			[
				'cache_dir_path' => self::CACHE_DIR,
			]
		);
	}

	protected function callGetRequestCachePath( array $cookies ) {
		return $this->get_reflective_method( 'get_request_cache_path', Cache::class )->invoke( $this->cache, $cookies );
	}

	public function testAnonymousPath() {
		$this->assertSame( self::CACHE_DIR . self::HOST . '/some-page', $this->callGetRequestCachePath( [] ) );
	}

	public function testIsolation() {
		$secret = str_repeat( 'a', 64 );
		$this->assertSame( '', Cache::user_bucket( 0, $secret ) );
		$this->assertSame( '', Cache::user_bucket( 4, 'short' ) );
		$this->assertNotSame( Cache::user_bucket( 4, $secret ), Cache::user_bucket( 5, $secret ) );
		$this->assertNotSame( Cache::user_bucket( 4, $secret ), Cache::user_bucket( 4, str_repeat( 'b', 64 ) ) );
		$this->assertTrue( Cache::has_login_marker( [ 'wordpress_logged_in_dummy' => '' ] ) );
		$this->assertFalse( Cache::has_login_marker( [ 'other' => 'wordpress_logged_in_dummy' ] ) );
	}
}
