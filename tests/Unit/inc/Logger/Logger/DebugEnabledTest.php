<?php
declare(strict_types=1);

namespace LionBoost\Tests\Unit\inc\Logger\Logger;

use Brain\Monkey\Functions;
use LionBoost\Logger\Logger;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Logger\Logger::debug_enabled
 *
 * @group Logger
 */
class DebugEnabledTest extends TestCase {
	public function testNoDiagnosticsBeforePluginBootstrap() {
		Functions\when( 'did_action' )->justReturn( 0 );
		$this->assertFalse( Logger::debug_enabled() );
	}

	public function testOnlySeverityTotalsAreSaved() {
		Functions\when( 'did_action' )->justReturn( 1 );
		Functions\when( 'get_option' )->justReturn( true );
		Functions\expect( 'update_option' )->once()->with( 'lionboost_diagnostics', [ 'warning' => 1 ], false );
		Logger::warning( 'Private URL', [ 'cookies' => 'private' ] );
		Logger::save_counts();
	}
}
