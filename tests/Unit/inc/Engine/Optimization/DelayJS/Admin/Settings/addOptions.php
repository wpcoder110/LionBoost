<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DelayJS\Admin\Settings;

use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Engine\Optimization\DelayJS\Admin\Settings;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DelayJS\Admin\Settings::add_options
 *
 * @group  DelayJS
 */
class Test_AddOptions extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $input, $expected ) {
		$options  = isset( $input['options'] )  ? $input['options']  : [];
		$settings = new Settings( Mockery::mock(Options::class) );

		$this->assertSame(
			$expected,
			$settings->add_options( $options )
		);
	}
}
