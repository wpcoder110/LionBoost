<?php
namespace LionBoost\Tests\Unit\inc\Engine\Admin\Database;

use Brain\Monkey\Functions;
use LionBoost\Engine\Admin\Database\ExpiredTransients;
use LionBoost\Tests\Unit\TestCase;

final class ExpiredTransientsTest extends TestCase {
	public function testExternalObjectCacheSkipsDatabaseWork() {
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( true );
		$this->assertSame( 0, ExpiredTransients::count() );
		$this->assertSame( 0, ExpiredTransients::clean() );
	}

	public function testPagesByIdAndLeavesRenewedAndNetworkValuesAlone() {
		$previous = $GLOBALS['wpdb'] ?? null;
		$db       = new class() {
			public $options = 'wp_2_options';
			public $cursors = [];

			public function esc_like( $pattern ) {
				return $pattern;
			}

			public function prepare( $sql, $table, $cursor, $regular, $network, $cutoff, $limit ) {
				$this->cursors[] = $cursor;
				return [ $cursor, $limit ];
			}

			public function get_results( $args ) {
				list( $cursor, $limit ) = $args;
				$rows = [];
				for ( $id = $cursor + 1; $id <= min( 405, $cursor + $limit ); ++$id ) {
					$rows[] = (object) [
						'option_id'   => $id,
						'option_name' => 4 === $id ? '_site_transient_timeout_network' : '_transient_timeout_key' . $id,
					];
				}
				return $rows;
			}
		};
		Functions\when( 'wp_using_ext_object_cache' )->justReturn( false );
		Functions\when( 'is_multisite' )->justReturn( true );
		Functions\expect( 'get_site_transient' )->never();
		Functions\expect( 'get_transient' )->times( 404 )->andReturn( false );
		Functions\when( 'get_option' )->alias(
			static function ( $name ) {
				return '_transient_timeout_key3' === $name ? time() + 3600 : false;
			}
		);
		Functions\expect( 'wp_cache_delete' )->once()->with( 'expired_count', 'lionboost' );
		$GLOBALS['wpdb'] = $db;
		try {
			$this->assertSame( 403, ExpiredTransients::clean() );
			$this->assertSame( [ 0, 200, 400 ], $db->cursors );
		} finally {
			if ( null === $previous ) {
				unset( $GLOBALS['wpdb'] );
			} else {
				$GLOBALS['wpdb'] = $previous;
			}
		}
	}
}
