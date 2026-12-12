<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DelayJS\Admin\Settings;

use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Engine\Optimization\DelayJS\Admin\Settings;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DelayJS\Admin\Settings::maybe_disable_combine_js
 *
 * @group  DelayJS
 */
class Test_MaybeDisableCombineJs extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		$settings = new Settings( Mockery::mock(Options::class));

		$this->assertSame(
			$expected,
			$settings->maybe_disable_combine_js( $config['value'], $config['old_value'] )
		);
	}
}
