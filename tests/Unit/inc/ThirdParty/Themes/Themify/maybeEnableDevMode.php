<?php

namespace LionBoost\Tests\Unit\inc\ThirdParty\Themes\Themify;

use Mockery;
use LionBoost\Admin\Options_Data;
use LionBoost\Tests\Unit\TestCase;
use LionBoost\ThirdParty\Themes\Themify;

/**
 * Test class covering \LionBoost\ThirdParty\Themes\Themify::maybe_enable_dev_mode
 *
 * @group ThirdyParty
 */
class TestMaybeEnableDevMode extends TestCase {
	protected $options;
	protected $themify;

	public function set_up() {
		parent::set_up();

		$this->options = Mockery::mock(Options_Data::class);
		$this->themify = new Themify( $this->options );
	}

	/**
	 * @dataProvider configTestData
	 */
	public function testShouldReturnAsExpected( $config, $expected ) {
		$this->options
			->shouldReceive( 'get' )
			->with( 'remove_unused_css', false )
			->andReturn( $config['rucss_enabled'] );

		$this->assertSame(
			$expected,
			$this->themify->maybe_enable_dev_mode( $config['is_enabled'] )
		);
	}
}
