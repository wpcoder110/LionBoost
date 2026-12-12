<?php

namespace LionBoost\Tests\Unit\inc\Engine\Optimization\DelayJS\Admin\Settings;

use Brain\Monkey\Functions;
use Mockery;
use LionBoost\Admin\Options;
use LionBoost\Engine\Admin\Settings\Settings as AdminSettings;
use LionBoost\Engine\Optimization\DelayJS\Admin\Settings;
use LionBoost\Tests\Unit\TestCase;

/**
 * Test class covering \LionBoost\Engine\Optimization\DelayJS\Admin\Settings::sanitize_options
 *
 * @group  DelayJS
 */
class Test_SanitizeOptions extends TestCase {
	/**
	 * @dataProvider configTestData
	 */
	public function testShouldDoExpected( $config, $expected ) {
		Functions\when( 'lionboost_sanitize_textarea_field' )->justReturn( $config['sanitized_input']['delay_js_exclusions'] );

		$admin_settings = Mockery::mock( AdminSettings::class );
		$settings = new Settings( Mockery::mock(Options::class) );

		$admin_settings->shouldReceive('sanitize_checkbox')
			->withAnyArgs()
			->andReturnUsing(function ($input, $key) use ($config) {
				return $config['sanitized_input'][$key];
			});

		$this->assertSame(
			$expected,
			$settings->sanitize_options( $config['input'], $admin_settings )
		);
	}
}
