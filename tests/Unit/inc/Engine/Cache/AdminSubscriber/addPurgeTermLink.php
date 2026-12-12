<?php

namespace LionBoost\Tests\Unit\inc\Engine\Cache\AdminSubscriber;

use Mockery;
use Brain\Monkey\Functions;
use LionBoost\Tests\Fixtures\WP_Filesystem_Direct;
use WPMedia\PHPUnit\Unit\TestCase;
use LionBoost\Engine\Cache\AdminSubscriber;
use LionBoost\Engine\Cache\AdvancedCache;
use LionBoost\Engine\Cache\WPCache;

/**
 * Test class covering LionBoost\Engine\Cache\AdminSubscriber::add_purge_term_link
 *
 * @group Cache
 */
class Test_AddPurgeTermLink extends TestCase {
	private $subscriber;

	public function setUp() : void {
		parent::setUp();

		Functions\stubTranslationFunctions();

		$this->subscriber = new AdminSubscriber(
			Mockery::mock( AdvancedCache::class ),
			Mockery::mock( WPCache::class ),
			Mockery::mock( WP_Filesystem_Direct::class )
		);
	}

	/**
	 * @dataProvider providerTestData
	 */
	public function testShouldReturnActionsArray( $config, $expected ) {
		$actions = [];
		$term    = (object) [
			'term_id'  => 1,
			'taxonomy' => 'post_tag'
		];

		Functions\when( 'current_user_can' )->justReturn( $config['cap'] );
		Functions\when( 'wp_nonce_url' )->alias( function( $url ) {
			return str_replace( '&', '&amp;', "{$url}&_wpnonce=123456" );
		} );
		Functions\when( 'admin_url' )->alias( function( $path ) {
			return "http://example.org/wp-admin/{$path}";
		} );

		$actions = $this->subscriber->add_purge_term_link( $actions, $term );

		if ( $config['cap'] ) {
			$this->assertArrayHasKey( 'lionboost_purge', $actions );

			$this->assertSame( $expected, $actions['lionboost_purge'] );
		} else {
			$this->assertArrayNotHasKey( 'lionboost_purge', $actions );
		}
	}

	public function providerTestData() {
		return $this->getTestData( __DIR__, 'addPurgeTermLink' );
	}
}
