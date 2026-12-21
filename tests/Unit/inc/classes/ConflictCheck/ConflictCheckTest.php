<?php

namespace LionBoost\Tests\Unit\inc\classes\ConflictCheck;

use Brain\Monkey\Filters;
use Brain\Monkey\Functions;
use LionBoost_Conflict_Check;
use WPMedia\PHPUnit\Unit\TestCase;

/**
 * @covers LionBoost_Conflict_Check
 * @group  ConflictCheck
 */
class ConflictCheckTest extends TestCase {
	public static function setUpBeforeClass(): void {
		parent::setUpBeforeClass();

		require_once LIONBOOST_PLUGIN_ROOT . 'inc/classes/class-lionboost-conflict-check.php';
	}

	private function mockActivePlugins( array $plugins ) {
		Functions\stubTranslationFunctions();
		Functions\when( 'is_multisite' )->justReturn( false );
		Functions\when( 'get_option' )->alias(
			function ( $name, $default = false ) use ( $plugins ) {
				return 'active_plugins' === $name ? $plugins : $default;
			}
		);
	}

	public function testNoConflictWhenOnlyUnrelatedPluginsAreActive() {
		$this->mockActivePlugins( [ 'akismet/akismet.php', 'lionboost/lionboost.php' ] );

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertFalse( $check->has_incompatible_cache() );
		$this->assertSame( [], $check->get_active_conflicts() );
	}

	public function testFindsIncompatibleCacheInAnyFolder() {
		$this->mockActivePlugins( [ 'wp-rocket-pro/wp-rocket.php' ] );

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertTrue( $check->has_incompatible_cache() );
		$this->assertSame( [ 'wp-rocket' => 'another page cache plugin' ], $check->get_active_conflicts() );
	}

	public function testFindsKnownCachePlugins() {
		$this->mockActivePlugins( [ 'w3-total-cache/w3-total-cache.php', 'litespeed-cache/litespeed-cache.php' ] );

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertSame(
			[
				'w3-total-cache/w3-total-cache.php'   => 'W3 Total Cache',
				'litespeed-cache/litespeed-cache.php' => 'LiteSpeed Cache',
			],
			$check->get_active_conflicts()
		);
	}

	public function testFilterCanAddAConflict() {
		$this->mockActivePlugins( [ 'my-cache/my-cache.php' ] );

		Filters\expectApplied( 'lionboost_conflicting_plugins' )
			->once()
			->andReturnUsing(
				function ( $plugins ) {
					$plugins['my-cache/my-cache.php'] = 'My Cache';
					return $plugins;
				}
			);

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertSame( [ 'my-cache/my-cache.php' => 'My Cache' ], $check->get_active_conflicts() );
	}

	public function testCheckPausesLoadingWhenIncompatibleCacheIsActive() {
		$this->mockActivePlugins( [ 'wp-rocket/wp-rocket.php' ] );
		Functions\expect( 'register_activation_hook' )->once();

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertFalse( $check->check() );
		$this->assertNotFalse( has_action( 'admin_notices', [ $check, 'paused_notice' ] ) );
	}

	public function testCheckLoadsWhenNothingConflicts() {
		$this->mockActivePlugins( [] );
		Functions\expect( 'register_activation_hook' )->once();

		$check = new LionBoost_Conflict_Check( 'lionboost/lionboost.php' );

		$this->assertTrue( $check->check() );
		$this->assertFalse( has_action( 'admin_notices', [ $check, 'paused_notice' ] ) );
	}
}
