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
	protected function setUp(): void {
		parent::setUp();

		$_SERVER['HTTP_HOST'] = 'example.org';

		$this->reset_logger_cache();
	}

	protected function tearDown(): void {
		$this->reset_logger_cache();

		unset( $_SERVER['REQUEST_URI'], $_SERVER['HTTP_HOST'] );

		parent::tearDown();
	}

	/**
	 * Reset Logger static cache properties using reflection
	 */
	private function reset_logger_cache() {
		try {
			$this->set_reflective_property( null, 'debug_enabled_cache', Logger::class );
		} catch ( \ReflectionException $e ) {
			// Property not present on this version; nothing to reset.
		}
	}

	/**
	 * @runInSeparateProcess
	 * @preserveGlobalState disabled
	 * @dataProvider configTestData
	 */
	public function testShouldReturnExpected( $config, $expected ) {
		if ( isset( $config['LIONBOOST_DEBUG'] ) ) {
			define( 'LIONBOOST_DEBUG', $config['LIONBOOST_DEBUG'] );
		}

		$_SERVER['REQUEST_URI'] = $config['REQUEST_URI'] ?? '/';

		$result = Logger::debug_enabled();

		$this->assertSame( $expected, $result );

		// Test caching behavior if specified
		if ( isset( $config['test_cache'] ) && $config['test_cache'] ) {
			// Call again without re-mocking to verify cache is used
			$result2 = Logger::debug_enabled();
			$this->assertSame( $expected, $result2 );
		}
	}
}
